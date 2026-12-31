<?php
namespace App\Policies;

use App\Models\JobApplication;
use App\Models\User;

class JobApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('applications.view');
    }

    public function view(User $user, JobApplication $model): bool
    {
        return $user->can('applications.view');
    }

    public function review(User $user, JobApplication $model): bool
    {
        return $user->can('applications.review');
    }

    public function updateStatus(User $user, JobApplication $model): bool
    {
        return $user->can('applications.status');
    }

    public function export(User $user): bool
    {
        return $user->can('applications.export');
    }

    public function downloadCv(User $user, JobApplication $model): bool
    {
        return $user->can('applications.view');
    }
}