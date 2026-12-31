<?php
namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class QualityAssurancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('quality.manage');
    }

    public function view(User $user, Model $model): bool
    {
        return $user->can('quality.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('quality.manage');
    }

    public function update(User $user, Model $model): bool
    {
        return $user->can('quality.manage');
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->can('quality.manage');
    }
}