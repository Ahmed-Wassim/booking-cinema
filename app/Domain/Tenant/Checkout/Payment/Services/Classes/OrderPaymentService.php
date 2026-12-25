<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Checkout\Payment\Services\Classes;

use App\Domain\Shared\Payments\Exceptions\PaymentNotConfiguredException;
use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Domain\Tenant\Checkout\Payment\Repositories\Interfaces\IPaymentRepository;
use App\Domain\Tenant\Checkout\Payment\Services\Interfaces\IOrderPaymentService;
use App\Domain\Tenant\Home\Booking\Enums\BookingStatus;
use App\Domain\Tenant\Home\Booking\Services\Interfaces\IBookingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderPaymentService implements IOrderPaymentService
{
    public function __construct(
        protected IBookingService $bookingService,
        protected IPaymentRepository $paymentRepository,
        protected WassimoClientFactory $clientFactory,
    ) {}

    public function initiatePayment(array $data): array
    {
        $booking = $this->getAndValidateBooking($data['booking_id']);

        $account = $this->clientFactory->currentTenantAccount();
        if (! $account || ! $account->isActive()) {
            throw new PaymentNotConfiguredException('Online payment is not configured for this cinema yet.');
        }

        $existing = $this->paymentRepository->first(['booking_id' => $booking->id, 'status' => 'pending']);
        if ($existing && $existing->wassimo_payment_id && $existing->created_at && strtotime((string) $existing->created_at) > time() - 120) {
            throw new \InvalidArgumentException('A payment attempt is already in progress for this booking.');
        }

        $client = $this->clientFactory->forTenantAccount($account);
        $currency = strtoupper((string) ($booking->currency ?: config('wassimo-payment.default_currency', 'AED')));
        $method = $data['method'] ?? $account->payment_method ?? config('wassimo-payment.tenant.method');
        $option = $client->resolveOption($currency, $method ? (string) $method : null, $account->provider_account_id);

        $reference = 'booking-' . $booking->id . '-' . (string) Str::uuid();
        $payment = $this->createPendingPayment($booking, $reference, $currency, $option);

        $createdId = null;
        try {
            $created = $client->createPayment([
                'reference' => $reference,
                'amount_minor' => WassimoPaymentClient::toMinorUnits((string) $booking->total_price, $currency),
                'currency' => $currency,
                'provider_account_id' => $option['provider_account_id'],
                'method' => $option['method'],
                'customer_details' => $this->customerDetails($booking),
            ], $reference);
            $createdId = $created['id'];

            $this->paymentRepository->updateWhere(['wassimo_payment_id' => $created['id']], ['id' => $payment->id]);

            $charge = $client->charge(
                (string) $created['id'],
                request()->getSchemeAndHttpHost() . "/booking/{$booking->id}/success"
            );

            if (! empty($charge['attempt_id'])) {
                try {
                    $this->paymentRepository->updateWhere(['attempt_id' => $charge['attempt_id']], ['id' => $payment->id]);
                } catch (\Throwable $persistError) {
                    Log::warning('Could not persist Wassimo attempt_id', ['payment_id' => $payment->id, 'error' => $persistError->getMessage()]);
                }
            }
        } catch (\Throwable $e) {
            if (! $createdId) {
                $this->paymentRepository->updateWhere([
                    'status' => 'failed',
                    'payload' => ['error' => $e->getMessage()],
                ], ['id' => $payment->id]);
            }

            throw $e;
        }

        return [
            'redirect_url' => $charge['redirect_url'] ?? null,
            'payment_id' => $payment->id,
            'reference' => $reference,
            'status' => ($charge['redirect_url'] ?? null) ? 'pending' : 'processing',
        ];
    }

    public function handleWebhook(array $event): bool
    {
        $data = $event['data'] ?? [];
        $reference = $data['reference'] ?? null;
        $wassimoId = $data['payment_id'] ?? null;

        $payment = $reference
            ? $this->paymentRepository->first(['reference' => $reference])
            : ($wassimoId ? $this->paymentRepository->first(['wassimo_payment_id' => $wassimoId]) : null);

        if (! $payment) {
            Log::warning('Wassimo webhook for unknown payment reference', ['reference' => $reference, 'payment_id' => $wassimoId]);

            return false;
        }

        $expectedMinor = WassimoPaymentClient::toMinorUnits((string) $payment->amount, (string) $payment->currency);
        $eventMinor = is_numeric($data['amount_minor'] ?? null) ? (int) $data['amount_minor'] : null;
        if ($eventMinor !== $expectedMinor || strtoupper((string) ($data['currency'] ?? '')) !== strtoupper((string) $payment->currency)) {
            Log::error('Wassimo webhook amount/currency mismatch', ['payment_id' => $payment->id, 'expected_minor' => $expectedMinor]);

            return false;
        }

        if (($event['event_type'] ?? null) === 'payment.succeeded') {
            if ($payment->status !== 'success') {
                $this->paymentRepository->updateWhere([
                    'status' => 'success',
                    'transaction_ref' => $wassimoId,
                    'payload' => $event,
                ], ['id' => $payment->id]);
            }

            try {
                $booking = $this->bookingService->findBooking((int) $payment->booking_id);
                if ($booking->status === BookingStatus::PAID) {
                    return true;
                }
                $this->bookingService->confirmBookingPayment((int) $payment->booking_id);
            } catch (\Throwable $e) {
                Log::error('Wassimo payment succeeded but booking fulfilment failed', ['booking_id' => $payment->booking_id, 'error' => $e->getMessage()]);

                return false;
            }

            return true;
        }

        if (($event['event_type'] ?? null) === 'payment.failed') {
            if ($payment->status !== 'success') {
                $this->paymentRepository->updateWhere([
                    'status' => 'failed',
                    'transaction_ref' => $wassimoId,
                    'payload' => $event,
                ], ['id' => $payment->id]);
            }

            return true;
        }

        return false;
    }

    public function syncPaymentStatus(int $bookingId): void
    {
        $payment = $this->paymentRepository->first(['booking_id' => $bookingId, 'status' => 'pending']);
        $account = $this->clientFactory->currentTenantAccount();

        if (! $payment?->wassimo_payment_id || ! $account || ! $account->isActive()) {
            return;
        }

        $providerPayment = $this->clientFactory->forTenantAccount($account)->getPayment($payment->wassimo_payment_id);

        if (($providerPayment['id'] ?? null) !== $payment->wassimo_payment_id
            || ($providerPayment['reference'] ?? null) !== $payment->reference) {
            return;
        }

        $eventType = match ($providerPayment['status'] ?? null) {
            'succeeded' => 'payment.succeeded',
            'failed' => 'payment.failed',
            default => null,
        };

        if ($eventType) {
            $this->handleWebhook(['event_type' => $eventType, 'data' => $providerPayment]);
        }
    }

    protected function getAndValidateBooking(int|string $bookingId)
    {
        $booking = $this->bookingService->findBooking((int) $bookingId);
        if ($booking->status === BookingStatus::PAID) {
            throw new \InvalidArgumentException('Booking is already paid.');
        }
        if ($booking->status === BookingStatus::CANCELLED) {
            throw new \InvalidArgumentException('Booking is cancelled.');
        }

        return $booking;
    }

    protected function createPendingPayment($booking, string $reference, string $currency, array $option)
    {
        return $this->paymentRepository->create([
            'booking_id' => $booking->id,
            'amount' => (float) $booking->total_price,
            'currency' => $currency,
            'status' => 'pending',
            'gateway' => 'wassimo',
            'reference' => $reference,
            'provider_account_id' => $option['provider_account_id'],
            'method' => $option['method'],
        ]);
    }

    protected function customerDetails($booking): array
    {
        $customer = $booking->customer ?? null;
        $details = [
            'name' => $customer?->name ?: 'Guest',
            'email' => $customer?->email ?: 'guest@example.com',
        ];
        $phone = trim(trim((string) ($customer?->phone_country_code ?? '')) . trim((string) ($customer?->phone ?? '')));
        if ($phone !== '') {
            $details['phone'] = str_starts_with($phone, '+') ? $phone : '+' . ltrim($phone, '+');
        }

        return $details;
    }
}
