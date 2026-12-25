<?php

namespace App\Policies;

use App\Models\Template;
use App\Models\User;

class TemplatePolicy
{
    private const PERMISSION_BASE_NAME = 'template-';

    public function viewAny(User $user): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'view');
    }

    public function view(User $user, Template $template): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'view');
    }

    public function update(User $user, Template $template): bool
    {
        return $user->hasRole('super-admin') || $user->hasPermissionTo(self::PERMISSION_BASE_NAME . 'update');
    }
}
