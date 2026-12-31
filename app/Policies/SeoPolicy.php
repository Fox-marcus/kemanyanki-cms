<?php
namespace App\Policies;

use App\Models\User;

class SeoPolicy
{
    public function manage(User $user): bool { return $user->can('seo.manage'); }
}