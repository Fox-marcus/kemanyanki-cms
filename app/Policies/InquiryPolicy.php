<?php
namespace App\Policies;

use App\Models\Inquiry;
use App\Models\User;

class InquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('inquiries.view');
    }

    public function view(User $user, Inquiry $model): bool
    {
        return $user->can('inquiries.view');
    }

    public function assign(User $user, Inquiry $model): bool
    {
        return $user->can('inquiries.assign');
    }

    public function updateStatus(User $user, Inquiry $model): bool
    {
        return $user->can('inquiries.status');
    }

    public function addNote(User $user, Inquiry $model): bool
    {
        return $user->can('inquiries.notes');
    }

    public function export(User $user): bool
    {
        return $user->can('inquiries.export');
    }
}