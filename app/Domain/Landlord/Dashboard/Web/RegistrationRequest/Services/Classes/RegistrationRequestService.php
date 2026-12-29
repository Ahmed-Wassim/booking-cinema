<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Classes;

use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Interfaces\IRegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Interfaces\IRegistrationRequestService;
use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Landlord\Enums\RegistrationRequestStatusEnum;
use App\Models\RegistrationRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegistrationRequestService implements IRegistrationRequestService
{
    public function __construct(protected IRegistrationRequestRepository $registrationRequestRepository
    ) {}

    public function store(array $data): RegistrationRequest
    {
        $fullDomain = $data['domain'].config('tenancy.tenant_domain_suffix', '.cinema.test');

        $existingByEmail = RegistrationRequest::query()->where('email', $data['email'])->first();
        $existingByDomain = RegistrationRequest::query()->where('domain', $fullDomain)->first();
        $existing = $existingByEmail ?? $existingByDomain;

        if ($existing) {
            $sameRegistration = ! $existingByEmail || ! $existingByDomain || $existingByEmail->is($existingByDomain);

            if (! $sameRegistration || ! $this->canResume($existing, (string) $data['password'])) {
                throw ValidationException::withMessages([
                    $existingByEmail ? 'email' : 'domain' => 'This registration can no longer be resumed.',
                ]);
            }

            $existing->update([
                'company_name' => $data['company_name'],
                'domain' => $fullDomain,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'template_id' => $data['template_id'],
                'template_palette_id' => $data['template_palette_id'],
                'plan_id' => null,
                'status' => RegistrationRequestStatusEnum::PENDING,
            ]);

            return $existing->refresh();
        }

        return $this->registrationRequestRepository->create([
            'company_name' => $data['company_name'],
            'domain' => $fullDomain,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'template_id' => $data['template_id'],
            'template_palette_id' => $data['template_palette_id'],
            'status' => RegistrationRequestStatusEnum::PENDING,
        ]);
    }

    private function canResume(RegistrationRequest $request, string $password): bool
    {
        if ($request->status !== RegistrationRequestStatusEnum::PENDING
            || $request->payments()->whereIn('status', [PaymentStatusEnum::PAID, PaymentStatusEnum::PENDING])->exists()) {
            return false;
        }

        try {
            return Hash::check($password, $request->password);
        } catch (\Throwable) {
            return false;
        }
    }
}
