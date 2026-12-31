<?php
namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('users.view');
    }

    public function view(User $user, User $model): bool
    {
        return $user->can('users.view');
    }

    public function create(User $user): bool
    {
        return $user->can('users.create');
    }

    public function update(User $user, User $model): bool
    {
        // Cannot edit self via user management (use profile instead)
        if ($user->id === $model->id) return false;
        return $user->can('users.edit');
    }

    public function delete(User $user, User $model): bool
    {
        // Cannot delete self
        if ($user->id === $model->id) return false;
        // Cannot delete super_admin unless you are super_admin
        if ($model->hasRole('super_admin') && !$user->hasRole('super_admin')) return false;
        return $user->can('users.delete');
    }

    public function assignRoles(User $user): bool
    {
        return $user->can('users.assign-roles');
    }
}