<?php

namespace App\Policies;

use App\Models\User;

class OperationalDataPolicy extends RoleBasedPolicy
{
    protected function allowedRoles(): array
    {
        return [User::ROLE_SUPER_ADMIN, User::ROLE_OPERATOR_DATA];
    }
}
