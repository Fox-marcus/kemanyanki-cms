<?php
namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class HseContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('hse.manage');
    }

    public function view(User $user, Model $model): bool
    {
        return $user->can('hse.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('hse.manage');
    }

    public function update(User $user, Model $model): bool
    {
        return $user->can('hse.manage');
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->can('hse.manage');
    }
}