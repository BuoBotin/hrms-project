<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\User;

class JobPostingPolicy
{
    /**
     * Determine if the user can view any job postings.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can view the job posting.
     */
    public function view(User $user, JobPosting $jobPosting): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can create job postings.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can update the job posting.
     */
    public function update(User $user, JobPosting $jobPosting): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can delete the job posting.
     */
    public function delete(User $user, JobPosting $jobPosting): bool
    {
        return $user->role === 'admin';
    }
}
