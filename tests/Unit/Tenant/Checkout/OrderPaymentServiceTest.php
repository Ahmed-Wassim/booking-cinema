<?php

use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Domain\Tenant\Checkout\Payment\Services\Classes\OrderPaymentService;
use App\Models\Tenant\Booking;
use App\Models\Tenant\Payment;
use App\Models\TenantWassimoAccount;
use Illuminate\Support\Facades\Http;

class TenantCheckoutDummyRepository implements \App\Domain\Tenant\Checkout\Payment\Repositories\Interfaces\IPaymentRepository
{
    public ?array $created = null;
    public array $updates = [];
    public ?Payment $existing = null;

    public function create(array $data)
    {
        $this->created = $data;
        $payment = new Payment($data);
        $payment->id = 999;

        return $payment;
    }

    public function updateWhere(array $data, array $conditions = [])
    {
        $this->updates[] = [$data, $conditions];
    }

    public function first(array $conditions = [], array $relations = [], array $select = ['*'], array $orConditions = [], array $groupBy = [])
    {
        return $this->existing;
    }
}

class TenantCheckoutDummyBookingService implements \App\Domain\Tenant\Home\Booking\Services\Interfaces\IBookingService
{
    public bool $confirmed = false;

    public function createBooking(array $data): Booking
    {
        return new Booking();
    }

    public function confirmBookingPayment(int $bookingId): Booking
    {
        $this->confirmed = true;

        return new Booking();
    }

    public function findBooking(int $id): Booking
    {
        $booking = new Booking();
        $booking->forceFill([
            'id' => $id,
            'total_price' => '100.00',
            'currency' => 'USD',
            'status' => 'pending',
        ]);
        $booking->setRelation('customer', (object) ['name' => 'Test', 'email' => 'test@example.com', 'phone_country_code' => null, 'phone' => null]);

        return $booking;
    }
}

class TenantCheckoutDummyFactory extends WassimoClientFactory
{
    public function currentTenantAccount(): ?TenantWassimoAccount
    {
        $account = new TenantWassimoAccount();
        $account->forceFill(['tenant_id' => 'tenant-1', 'status' => 'active', 'api_token' => 'wpk_test_token', 'payment_method' => 'creditcard']);

        return $account;
    }

    public function forTenantAccount(TenantWassimoAccount $account): WassimoPaymentClient
    {
        return new WassimoPaymentClient('http://wassimo.test', 'wpk_test_token');
    }
}

function tenantCheckoutFakeHttp(): void
{
    Http::fake([
        'wassimo.test/v1/options*' => Http::response([
            'options' => [[
                'provider_account_id' => '11111111-1111-4111-8111-111111111111',
                'gateway' => 'paytabs',
                'methods' => ['creditcard'],
                'currencies' => ['USD'],
            ]],
        ]),
        'wassimo.test/v1/payments/*/charge' => Http::response([
            'attempt_id' => '33333333-3333-4333-8333-333333333333',
            'redirect_url' => 'https://paytabs.example/checkout',
        ], 201),
        'wassimo.test/v1/payments' => Http::response([
            'id' => '22222222-2222-4222-8222-222222222222',
            'status' => 'created',
        ], 201),
    ]);
}

it('initiates a wassimo payment and stores the reference', function () {
    tenantCheckoutFakeHttp();

    $repo = new TenantCheckoutDummyRepository();
    $service = new OrderPaymentService(new TenantCheckoutDummyBookingService(), $repo, new TenantCheckoutDummyFactory());

    $result = $service->initiatePayment(['booking_id' => 42]);

    expect($result['redirect_url'])->toBe('https://paytabs.example/checkout')
        ->and($repo->created['gateway'])->toBe('wassimo')
        ->and($repo->created['currency'])->toBe('USD')
        ->and($repo->created['reference'])->toStartWith('booking-42-');
});

it('confirms the booking on a succeeded webhook', function () {
    $repo = new TenantCheckoutDummyRepository();
    $payment = new Payment();
    $payment->forceFill([
        'id' => 999,
        'booking_id' => 42,
        'amount' => '100.00',
        'currency' => 'USD',
        'status' => 'pending',
        'reference' => 'booking-42-ref',
        'wassimo_payment_id' => '22222222-2222-4222-8222-222222222222',
    ]);
    $repo->existing = $payment;

    $bookingService = new TenantCheckoutDummyBookingService();
    $service = new OrderPaymentService($bookingService, $repo, new TenantCheckoutDummyFactory());

    $applied = $service->handleWebhook([
        'event_type' => 'payment.succeeded',
        'data' => [
            'reference' => 'booking-42-ref',
            'payment_id' => '22222222-2222-4222-8222-222222222222',
            'amount_minor' => 10000,
            'currency' => 'USD',
            'status' => 'succeeded',
        ],
    ]);

    expect($applied)->toBeTrue()
        ->and($bookingService->confirmed)->toBeTrue()
        ->and($repo->updates[0][0]['status'])->toBe('success');
});

it('ignores a webhook with a mismatched amount', function () {
    $repo = new TenantCheckoutDummyRepository();
    $payment = new Payment();
    $payment->forceFill([
        'id' => 999,
        'booking_id' => 42,
        'amount' => '100.00',
        'currency' => 'USD',
        'status' => 'pending',
        'reference' => 'booking-42-ref',
    ]);
    $repo->existing = $payment;

    $bookingService = new TenantCheckoutDummyBookingService();
    $service = new OrderPaymentService($bookingService, $repo, new TenantCheckoutDummyFactory());

    $applied = $service->handleWebhook([
        'event_type' => 'payment.succeeded',
        'data' => [
            'reference' => 'booking-42-ref',
            'payment_id' => '22222222-2222-4222-8222-222222222222',
            'amount_minor' => 9999,
            'currency' => 'USD',
            'status' => 'succeeded',
        ],
    ]);

    expect($applied)->toBeFalse()
        ->and($bookingService->confirmed)->toBeFalse();
});
