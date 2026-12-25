<?php

namespace App\Policies;

use App\Models\TenantThemeChangeRequest;
use App\Models\User;

class TenantThemeChangeRequestPolicy
{
    private const PERMISSION_BASE_NAME = 'theme-change-request-';

    public function viewAny(User $user): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'view');
    }

    public function view(User $user, TenantThemeChangeRequest $themeChangeRequest): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'view');
    }

    public function update(User $user, TenantThemeChangeRequest $themeChangeRequest): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'update');
    }
}
