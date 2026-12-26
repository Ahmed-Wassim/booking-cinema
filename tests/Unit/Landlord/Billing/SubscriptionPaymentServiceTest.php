<?php

use App\Domain\Landlord\Billing\Payment\Services\SubscriptionPaymentService;
use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\RegistrationRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Http;

class LandlordDummyPaymentRepository implements \App\Domain\Landlord\Dashboard\Web\Payment\Repositories\Interfaces\IPaymentRepository
{
    public ?array $created = null;
    public ?array $updated = null;
    public ?Payment $existing = null;

    public function findByReference(string $reference): ?Payment
    {
        return $this->existing;
    }

    public function findByWassimoId(string $wassimoId): ?Payment
    {
        return $this->existing;
    }

    public function getByTenant(string $tenantId)
    {
        return null;
    }

    public function updateStatus(int $id, string $status, array $extra = []): Model
    {
        $this->updated = compact('id', 'status', 'extra');

        return new Payment();
    }

    public function create(array $data): Payment
    {
        $this->created = $data;
        $payment = new Payment($data);
        $payment->id = 123;

        return $payment;
    }

    public function updateWhere(array $data, array $conditions = [])
    {
        $this->updated = ['data' => $data, 'conditions' => $conditions];
    }

    public function first(array $conditions = [], array $relations = [], array $select = ['*'], array $orConditions = [], array $groupBy = [])
    {
        return null;
    }
}

class LandlordDummyPlanRepository implements \App\Domain\Landlord\Dashboard\Web\Plan\Repositories\Interfaces\IPlanRepository
{
    public function findOrFail(int $id)
    {
        $plan = new Plan();
        $plan->forceFill(['id' => $id, 'name' => 'Basic', 'price' => '77.70', 'currency' => 'EGP']);

        return $plan;
    }
}

class LandlordDummySubscriptionRepository implements \App\Domain\Landlord\Dashboard\Web\Subscription\Repositories\Interfaces\ISubscriptionRepository
{
    public function findPendingByTenantAndPlan(string $tenantId, int $planId): ?Model
    {
        return null;
    }

    public function activate(int $id, ?int $paymentId = null): Model
    {
        return new class extends Model {};
    }
}

class LandlordDummyRegistrationRepository implements \App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Interfaces\IRegistrationRequestRepository
{
    public function findOrFail(int $id)
    {
        $request = Mockery::mock(RegistrationRequest::class)->makePartial();
        $request->forceFill(['id' => $id]);
        $payments = Mockery::mock(MorphMany::class);
        $payments->shouldReceive('where')->once()->andReturnSelf();
        $payments->shouldReceive('latest')->once()->andReturnSelf();
        $payments->shouldReceive('first')->once()->andReturnNull();
        $request->shouldReceive('payments')->andReturn($payments);

        return $request;
    }

    public function updateWhere(array $data, array $conditions = [])
    {
    }
}

class LandlordDummyClientFactory extends WassimoClientFactory
{
    public function forPlatform(): WassimoPaymentClient
    {
        return new WassimoPaymentClient('http://wassimo.test', 'wpk_test_token');
    }
}

function landlordFakeHttp(): void
{
    Http::fake([
        'wassimo.test/v1/options*' => Http::response([
            'options' => [[
                'provider_account_id' => '11111111-1111-4111-8111-111111111111',
                'gateway' => 'paytabs',
                'methods' => ['creditcard'],
                'currencies' => ['EGP'],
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

function landlordMakeService(LandlordDummyPaymentRepository $repo): SubscriptionPaymentService
{
    return new SubscriptionPaymentService(
        $repo,
        new LandlordDummyPlanRepository(),
        new LandlordDummySubscriptionRepository(),
        new LandlordDummyRegistrationRepository(),
        new LandlordDummyClientFactory(),
    );
}

it('starts a wassimo subscription payment and returns redirect data', function () {
    landlordFakeHttp();
    $repo = new LandlordDummyPaymentRepository();

    $result = landlordMakeService($repo)->initiatePayment([
        'plan' => (object) ['id' => 5],
        'tenantName' => 'Bob',
        'tenantEmail' => 'bob@test.example',
        'registrationId' => 42,
        'amount' => '77.70',
        'currency' => 'EGP',
    ]);

    expect($result['redirect_url'])->toBe('https://paytabs.example/checkout')
        ->and($result['payment_id'])->toBe(123)
        ->and($repo->created['status'])->toBe(PaymentStatusEnum::PENDING->value)
        ->and(is_a($repo->created['payable_type'], RegistrationRequest::class, true))->toBeTrue()
        ->and($repo->created['payable_id'])->toBe(42)
        ->and($repo->created['reference'])->toStartWith('subscription-5-');
});

it('marks the payment paid on a succeeded webhook', function () {
    $repo = new LandlordDummyPaymentRepository();
    $payment = new Payment();
    $payment->forceFill([
        'id' => 123,
        'amount' => '77.70',
        'currency' => 'EGP',
        'reference' => 'subscription-5-ref',
        'status' => 'pending',
    ]);
    $repo->existing = $payment;

    $applied = landlordMakeService($repo)->handleWebhook([
        'event_type' => 'payment.succeeded',
        'data' => [
            'reference' => 'subscription-5-ref',
            'payment_id' => '22222222-2222-4222-8222-222222222222',
            'amount_minor' => 7770,
            'currency' => 'EGP',
            'status' => 'succeeded',
        ],
    ]);

    expect($applied)->toBeTrue()
        ->and($repo->updated['status'])->toBe(PaymentStatusEnum::PAID->value)
        ->and($repo->updated['extra']['callback_data']['data']['payment_id'])->toBe('22222222-2222-4222-8222-222222222222');
});
