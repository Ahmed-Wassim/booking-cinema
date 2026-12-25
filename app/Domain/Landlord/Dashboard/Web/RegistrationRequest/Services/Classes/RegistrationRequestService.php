<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Classes;

use App\Domain\Landlord\Enums\RegistrationRequestStatusEnum;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Interfaces\IRegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Interfaces\IRegistrationRequestService;
use App\Models\RegistrationRequest;
use Illuminate\Support\Facades\Hash;

class RegistrationRequestService implements IRegistrationRequestService
{
    public function __construct(protected IRegistrationRequestRepository $registrationRequestRepository
    ) {}

    public function store(array $data): RegistrationRequest
    {
        $fullDomain = $data['domain'] . config('tenancy.tenant_domain_suffix', '.cinema.test');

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
}
