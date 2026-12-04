<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends RoleBasedPolicy
{
    protected function allowedRoles(): array
    {
        return [User::ROLE_SUPER_ADMIN];
    }

    public function delete(User $user, Model $model): bool
    {
        return parent::delete($user, $model) && (int) $user->getKey() !== (int) $model->getKey();
    }
}
