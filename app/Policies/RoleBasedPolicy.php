<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class RoleBasedPolicy
{
    /**
     * @return array<int, string>
     */
    abstract protected function allowedRoles(): array;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }

    public function view(User $user, Model $model): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }

    public function update(User $user, Model $model): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasAnyRole($this->allowedRoles());
    }
}
