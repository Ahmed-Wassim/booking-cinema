<?php

declare(strict_types=1);

namespace App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Repositories\Classes;

use App\Domain\Landlord\Dashboard\Web\ThemeChangeRequest\Repositories\Interfaces\IThemeChangeRequestRepository;
use App\Domain\Landlord\Enums\ThemeChangeRequestStatusEnum;
use App\Domain\Shared\Repositories\Classes\AbstractRepository;
use App\Models\TenantThemeChangeRequest;

class ThemeChangeRequestRepository extends AbstractRepository implements IThemeChangeRequestRepository
{
    public function paginateByStatus(?string $status = null, int $perPage = 15)
    {
        $query = TenantThemeChangeRequest::query()
            ->with([
                'tenant.domains',
                'currentTemplate',
                'currentPalette',
                'requestedTemplate',
                'requestedPalette',
                'reviewer',
            ])
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function countPending(): int
    {
        return TenantThemeChangeRequest::query()
            ->where('status', ThemeChangeRequestStatusEnum::PENDING->value)
            ->count();
    }
}
