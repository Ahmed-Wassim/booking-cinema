<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Dashboard\Api\Appearance\Services\Interfaces;

use App\Models\Tenant;
use App\Models\Tenant\User;
use App\Models\TenantThemeChangeRequest;

interface IAppearanceService
{
    public function overview(Tenant $tenant): array;

    public function catalog(Tenant $tenant): array;

    public function submitChangeRequest(Tenant $tenant, User $user, array $data): TenantThemeChangeRequest;

    public function cancelChangeRequest(Tenant $tenant, int $requestId): void;
}
