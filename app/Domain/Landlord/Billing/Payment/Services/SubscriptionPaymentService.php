<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Billing\Payment\Services;

use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Landlord\Dashboard\Web\Payment\Repositories\Interfaces\IPaymentRepository;
use App\Domain\Landlord\Dashboard\Web\Plan\Repositories\Interfaces\IPlanRepository;
use App\Domain\Landlord\Dashboard\Web\Subscription\Repositories\Interfaces\ISubscriptionRepository;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Interfaces\IRegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\Payment\Services\Interfaces\IPaymentService;
use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Models\Payment;
use App\Models\RegistrationRequest;
use App\Models\TenantTemplatePurchase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPaymentService implements IPaymentService
{
    public function __construct(
        protected IPaymentRepository $paymentRepository,
        protected IPlanRepository $planRepository,
        protected ISubscriptionRepository $subscriptionRepository,
        protected IRegistrationRequestRepository $registrationRequestRepository,
        protected WassimoClientFactory $clientFactory,
    ) {}

    public function initiatePayment(array $data): array
    {
        $this->validateInitiateData($data);

        $plan = $this->resolvePlan($data);
        $tenantDetails = $this->prepareTenantDetails($data);
        $registrationRequest = $this->registrationRequestRepository->findOrFail((int) $data['registrationId']);
        $reference = 'subscription-' . $plan->id . '-' . (string) Str::uuid();

        $existing = $registrationRequest->payments()
            ->where('status', PaymentStatusEnum::PENDING)
            ->latest()
            ->first();
        if ($existing?->wassimo_payment_id && $existing->created_at?->isAfter(now()->subSeconds(120))) {
            throw new \InvalidArgumentException('A payment attempt is already in progress.');
        }

        $this->registrationRequestRepository->updateWhere(
            ['plan_id' => $plan->id],
            ['id' => $registrationRequest->id]
        );
        $payment = $this->createPendingPayment($registrationRequest, $data, $plan, $reference);

        $createdId = null;
        try {
            $client = $this->clientFactory->forPlatform();
            $currency = strtoupper((string) $payment->currency);
            $method = $data['method'] ?? config('wassimo-payment.platform.method');
            $option = $client->resolveOption($currency, $method ? (string) $method : null);

            $this->paymentRepository->updateWhere([
                'provider_account_id' => $option['provider_account_id'],
                'method' => $option['method'],
            ], ['id' => $payment->id]);
            $created = $client->createPayment([
                'reference' => $reference,
                'amount_minor' => WassimoPaymentClient::toMinorUnits((string) $payment->amount, $currency),
                'currency' => $currency,
                'provider_account_id' => $option['provider_account_id'],
                'method' => $option['method'],
                'customer_details' => [
                    'name' => $tenantDetails['name'],
                    'email' => $tenantDetails['email'],
                ],
            ], $reference);
            $createdId = $created['id'];

            $this->paymentRepository->updateStatus($payment->id, PaymentStatusEnum::PENDING->value, [
                'wassimo_payment_id' => $created['id'],
            ]);

            $charge = $client->charge(
                (string) $created['id'],
                $data['returnUrl'] ?? $this->getRouteSafely('payment.success')
            );

            if (! empty($charge['attempt_id'])) {
                try {
                    $this->paymentRepository->updateStatus($payment->id, PaymentStatusEnum::PENDING->value, [
                        'attempt_id' => $charge['attempt_id'],
                    ]);
                } catch (\Throwable $persistError) {
                    Log::warning('Could not persist Wassimo attempt_id', ['payment_id' => $payment->id, 'error' => $persistError->getMessage()]);
                }
            }
        } catch (\Throwable $e) {
            if (! $createdId) {
                $this->paymentRepository->updateStatus($payment->id, PaymentStatusEnum::FAILED->value, [
                    'callback_data' => ['error' => $e->getMessage()],
                ]);
            }

            throw $e;
        }

        return [
            'redirect_url' => $charge['redirect_url'] ?? null,
            'payment_id' => $payment->id,
            'reference' => $reference,
        ];
    }

    public function handleWebhook(array $event): bool
    {
        $data = $event['data'] ?? [];
        $payment = $this->findPayment($data);

        if (! $payment) {
            Log::warning('Wassimo webhook for unknown subscription payment', ['data' => $data]);

            return false;
        }

        $expectedMinor = WassimoPaymentClient::toMinorUnits((string) $payment->amount, (string) $payment->currency);
        $eventMinor = is_numeric($data['amount_minor'] ?? null) ? (int) $data['amount_minor'] : null;
        if ($eventMinor !== $expectedMinor || strtoupper((string) ($data['currency'] ?? '')) !== strtoupper((string) $payment->currency)) {
            Log::error('Wassimo webhook amount/currency mismatch', ['payment_id' => $payment->id, 'expected_minor' => $expectedMinor]);

            return false;
        }

        if (($event['event_type'] ?? null) === 'payment.succeeded') {
            $this->updatePaymentStatus($payment, true, $data, $event);

            return true;
        }

        if (($event['event_type'] ?? null) === 'payment.failed') {
            if ($payment->status !== PaymentStatusEnum::PAID) {
                $this->updatePaymentStatus($payment, false, $data, $event);
            }

            return true;
        }

        return false;
    }

    public function syncStatus(Payment $payment): void
    {
        if (! $payment->wassimo_payment_id) {
            return;
        }

        $providerPayment = $this->clientFactory->forPlatform()->getPayment($payment->wassimo_payment_id);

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

    private function validateInitiateData(array $data): void
    {
        if (! isset($data['plan']) && ! isset($data['planId'])) {
            throw new \InvalidArgumentException('Either plan object or planId must be provided.');
        }

        if (empty($data['registrationId'])) {
            throw new \InvalidArgumentException('A registration request is required for a plan payment.');
        }
    }

    private function resolvePlan(array $data): Model
    {
        if (isset($data['plan']) && is_object($data['plan']) && isset($data['plan']->id)) {
            return $this->planRepository->findOrFail((int) $data['plan']->id);
        }

        return $this->planRepository->findOrFail((int) $data['planId']);
    }

    private function prepareTenantDetails(array $data): array
    {
        return [
            'name' => $data['tenantName'] ?? 'Cinema Owner',
            'email' => $data['tenantEmail'] ?? 'user@example.com',
        ];
    }

    private function createPendingPayment(RegistrationRequest $registrationRequest, array $data, Model $plan, string $reference): object
    {
        return $this->paymentRepository->create([
            'payable_type' => $registrationRequest::class,
            'payable_id' => $registrationRequest->id,
            'reference' => $reference,
            'status' => PaymentStatusEnum::PENDING->value,
            'amount' => $data['amount'] ?? $plan->price,
            'currency' => $data['currency'] ?? $plan->currency ?? config('wassimo-payment.default_currency', 'AED'),
        ]);
    }

    private function getRouteSafely(string $routeName): string
    {
        try {
            return route($routeName);
        } catch (\Throwable) {
            return '';
        }
    }

    private function findPayment(array $data): ?object
    {
        $reference = $data['reference'] ?? null;
        $wassimoId = $data['payment_id'] ?? null;

        if ($reference) {
            $payment = $this->paymentRepository->findByReference($reference);
            if ($payment) {
                return $payment;
            }
        }

        return $wassimoId ? $this->paymentRepository->findByWassimoId($wassimoId) : null;
    }

    private function updatePaymentStatus(object $payment, bool $isSuccess, array $data, array $event): void
    {
        $newStatus = $isSuccess ? PaymentStatusEnum::PAID->value : PaymentStatusEnum::FAILED->value;

        $this->paymentRepository->updateStatus($payment->id, $newStatus, [
            'callback_data' => $event,
        ]);

        if ($isSuccess && $payment->payable instanceof TenantTemplatePurchase && ! $payment->payable->purchased_at) {
            $payment->payable->update(['purchased_at' => now()]);
        }
    }
}
