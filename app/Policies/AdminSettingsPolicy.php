<?php

namespace App\Policies;

use App\Models\User;

class AdminSettingsPolicy extends RoleBasedPolicy
{
    protected function allowedRoles(): array
    {
        return [User::ROLE_SUPER_ADMIN];
    }
}
