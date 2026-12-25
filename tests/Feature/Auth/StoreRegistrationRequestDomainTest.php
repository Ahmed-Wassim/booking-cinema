<?php

use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Classes\RegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Classes\RegistrationRequestService;
use App\Http\Requests\Auth\StoreRegistrationRequest;
use App\Models\RegistrationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stancl\Tenancy\Database\Models\Domain;

function validateRegistrationDomain(string $slug)
{
    $request = StoreRegistrationRequest::create('/register', 'POST', ['domain' => $slug]);

    return Validator::make($request->all(), [
        'domain' => $request->rules()['domain'],
    ]);
}

test('registration rejects a domain already used by a tenant or request', function () {
    DB::table('tenants')->insert(['id' => 'existing-cinema']);
    Domain::query()->create(['tenant_id' => 'existing-cinema', 'domain' => 'starlight.cinema.test']);

    expect(validateRegistrationDomain('starlight')->fails())->toBeTrue();
});

test('registration rejects a domain in an existing request', function () {
    DB::table('registration_requests')->insert([
        'company_name' => 'Existing Cinema',
        'domain' => 'starlight.cinema.test',
        'name' => 'Owner',
        'email' => 'owner@example.test',
        'password' => 'hashed-password',
        'status' => 'pending',
    ]);

    expect(validateRegistrationDomain('starlight')->fails())->toBeTrue();
});

test('registration uses the configured suffix and accepts a unique domain', function () {
    config(['tenancy.tenant_domain_suffix' => '-cinema.ahmedwassim.com']);

    expect(validateRegistrationDomain('available')->passes())->toBeTrue();

    $request = (new RegistrationRequestService(new RegistrationRequestRepository(new RegistrationRequest())))->store([
        'company_name' => 'Cinema',
        'domain' => 'available',
        'name' => 'Owner',
        'email' => 'available@example.test',
        'phone' => '+201000000000',
        'password' => 'password',
        'template_id' => null,
        'template_palette_id' => null,
    ]);

    expect($request->domain)->toBe('available-cinema.ahmedwassim.com');
});
