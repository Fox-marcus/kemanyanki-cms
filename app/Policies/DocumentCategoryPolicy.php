<?php
namespace App\Policies;

use App\Models\User;

class DocumentCategoryPolicy
{
    public function viewAny(User $user): bool { return $user->can('documents.view'); }
    public function create(User $user): bool { return $user->can('documents.create'); }
    public function update(User $user): bool { return $user->can('documents.edit'); }
    public function delete(User $user): bool { return $user->can('documents.delete'); }
}