<?php

use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Classes\RegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Classes\RegistrationRequestService;
use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Landlord\Enums\RegistrationRequestStatusEnum;
use App\Http\Requests\Auth\StoreRegistrationRequest;
use App\Models\RegistrationRequest;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    config(['database.connections.central' => [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
        'foreign_key_constraints' => true,
    ]]);
    DB::purge('central');
    DB::reconnect('central');

    Schema::connection('central')->create('users', function (Blueprint $table) {
        $table->id();
        $table->string('email')->unique();
    });
});

function resumeRegistrationService(): RegistrationRequestService
{
    return new RegistrationRequestService(new RegistrationRequestRepository(new RegistrationRequest));
}

function resumeRegistrationPayload(array $overrides = []): array
{
    return array_merge([
        'company_name' => 'Starlight Cinema',
        'domain' => 'starlight',
        'name' => 'Owner',
        'email' => 'owner@example.test',
        'phone' => '+201000000000',
        'password' => 'password',
        'password_confirmation' => 'password',
        'template_id' => null,
        'template_palette_id' => null,
    ], $overrides);
}

function validateResumeRegistration(array $payload, array $fields)
{
    $request = StoreRegistrationRequest::create('/register', 'POST', $payload);
    $rules = $request->rules();

    return Validator::make($payload, array_intersect_key($rules, array_flip($fields)));
}

test('validation allows resuming an unfinished registration with the original password', function () {
    resumeRegistrationService()->store(resumeRegistrationPayload());

    $validator = validateResumeRegistration(
        resumeRegistrationPayload(['company_name' => 'Updated Cinema']),
        ['email', 'domain']
    );

    expect($validator->passes())->toBeTrue();
});

test('validation rejects resuming an unfinished registration with the wrong password', function () {
    resumeRegistrationService()->store(resumeRegistrationPayload());

    $validator = validateResumeRegistration(
        resumeRegistrationPayload(['password' => 'wrong-password', 'password_confirmation' => 'wrong-password']),
        ['email', 'domain']
    );

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('email'))->toContain('unfinished registration');
    expect($validator->errors()->first('domain'))->toContain('unfinished registration');
});

test('service updates the existing unpaid pending registration instead of creating a duplicate', function () {
    $service = resumeRegistrationService();
    $original = $service->store(resumeRegistrationPayload());

    $resumed = $service->store(resumeRegistrationPayload([
        'company_name' => 'Starlight Cinema Updated',
        'name' => 'New Owner',
        'phone' => '+201111111111',
    ]));

    expect(RegistrationRequest::count())->toBe(1);
    expect($resumed->id)->toBe($original->id);
    expect($resumed->company_name)->toBe('Starlight Cinema Updated');
    expect($resumed->name)->toBe('New Owner');
    expect($resumed->phone)->toBe('+201111111111');
    expect($resumed->status)->toBe(RegistrationRequestStatusEnum::PENDING);
    expect(Hash::check('password', $resumed->password))->toBeTrue();
});

test('service allows changing the email while resuming by subdomain', function () {
    $service = resumeRegistrationService();
    $original = $service->store(resumeRegistrationPayload());

    $resumed = $service->store(resumeRegistrationPayload([
        'email' => 'new-owner@example.test',
    ]));

    expect(RegistrationRequest::count())->toBe(1);
    expect($resumed->id)->toBe($original->id);
    expect($resumed->email)->toBe('new-owner@example.test');
    expect($resumed->domain)->toBe('starlight'.config('tenancy.tenant_domain_suffix'));
});

test('a paid pending registration cannot be resumed', function () {
    $service = resumeRegistrationService();
    $registration = $service->store(resumeRegistrationPayload());

    $registration->payments()->create([
        'reference' => 'ref-paid-registration',
        'status' => PaymentStatusEnum::PAID,
        'amount' => 100,
        'currency' => 'AED',
    ]);

    $validator = validateResumeRegistration(resumeRegistrationPayload(), ['email', 'domain']);

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('email'))->toContain('paid registration awaiting approval');
    expect($validator->errors()->first('domain'))->toContain('paid registration awaiting approval');

    expect(fn () => $service->store(resumeRegistrationPayload()))
        ->toThrow(ValidationException::class);
    expect(RegistrationRequest::count())->toBe(1);
});

test('a registration with a pending payment cannot be resumed', function () {
    $service = resumeRegistrationService();
    $registration = $service->store(resumeRegistrationPayload());

    $registration->payments()->create([
        'reference' => 'ref-pending-registration',
        'status' => PaymentStatusEnum::PENDING,
        'amount' => 100,
        'currency' => 'AED',
    ]);

    $validator = validateResumeRegistration(resumeRegistrationPayload(), ['email', 'domain']);

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('email'))->toContain('payment awaiting a result');
    expect(fn () => $service->store(resumeRegistrationPayload()))
        ->toThrow(ValidationException::class);
});

test('approved and rejected registrations cannot be reused', function (RegistrationRequestStatusEnum $status) {
    $service = resumeRegistrationService();
    $registration = $service->store(resumeRegistrationPayload());
    $registration->update(['status' => $status]);

    $validator = validateResumeRegistration(resumeRegistrationPayload(), ['email', 'domain']);

    expect($validator->fails())->toBeTrue();
    expect(fn () => $service->store(resumeRegistrationPayload()))
        ->toThrow(ValidationException::class);
})->with([
    'approved' => [RegistrationRequestStatusEnum::APPROVED],
    'rejected' => [RegistrationRequestStatusEnum::REJECTED],
]);

test('email and subdomain from different pending registrations cannot be merged', function () {
    $service = resumeRegistrationService();
    $service->store(resumeRegistrationPayload(['email' => 'first@example.test', 'domain' => 'first']));
    $service->store(resumeRegistrationPayload([
        'email' => 'second@example.test',
        'domain' => 'second',
        'company_name' => 'Second Cinema',
    ]));

    $payload = resumeRegistrationPayload(['email' => 'first@example.test', 'domain' => 'second']);
    $validator = validateResumeRegistration($payload, ['email', 'domain']);

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->first('email'))->toContain('different registrations');

    expect(fn () => $service->store($payload))
        ->toThrow(ValidationException::class);
    expect(RegistrationRequest::count())->toBe(2);
});
