<?php
namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class ContentPolicy
{
    protected string $module = '';

    public function viewAny(User $user): bool
    {
        return $user->can("{$this->module}.view");
    }

    public function view(User $user, Model $model): bool
    {
        return $user->can("{$this->module}.view");
    }

    public function create(User $user): bool
    {
        return $user->can("{$this->module}.create");
    }

    public function update(User $user, Model $model): bool
    {
        return $user->can("{$this->module}.edit");
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->can("{$this->module}.delete");
    }

    public function publish(User $user, Model $model): bool
    {
        return $user->can("{$this->module}.publish");
    }

    public function approve(User $user, Model $model): bool
    {
        return $user->can("{$this->module}.approve");
    }
}