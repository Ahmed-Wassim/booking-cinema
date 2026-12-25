<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Services\Interfaces;

use App\Models\TenantThemeChangeRequest;

interface IThemeChangeRequestService
{
    public function listByStatus(?string $status = null, int $perPage = 15);

    public function pendingCount(): int;

    public function approve(TenantThemeChangeRequest $request, int $reviewerId, ?string $adminNote = null): TenantThemeChangeRequest;

    public function reject(TenantThemeChangeRequest $request, int $reviewerId, ?string $adminNote = null): TenantThemeChangeRequest;
}
