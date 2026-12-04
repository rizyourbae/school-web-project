<?php

namespace App\Policies;

use App\Models\User;

class EditorialContentPolicy extends RoleBasedPolicy
{
    protected function allowedRoles(): array
    {
        return [User::ROLE_SUPER_ADMIN, User::ROLE_EDITOR_HUMAS];
    }
}
