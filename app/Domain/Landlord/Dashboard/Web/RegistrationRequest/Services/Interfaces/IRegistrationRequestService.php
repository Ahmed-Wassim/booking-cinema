<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Services\Interfaces;

use App\Models\RegistrationRequest;

interface IRegistrationRequestService
{
    public function store(array $data): RegistrationRequest;
}
