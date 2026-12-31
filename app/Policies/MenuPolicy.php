<?php
namespace App\Policies;

use App\Models\User;

class MenuPolicy
{
    public function viewAny(User $user): bool { return $user->can('menus.manage'); }
    public function create(User $user): bool { return $user->can('menus.manage'); }
    public function update(User $user): bool { return $user->can('menus.manage'); }
    public function delete(User $user): bool { return $user->can('menus.manage'); }
}