<?php

namespace App\Policies;

use App\Models\Applicant;
use App\Models\User;

class ApplicantPolicy
{
    /**
     * Determine if the user can view any applicants.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can view the applicant.
     */
    public function view(User $user, Applicant $applicant): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can update the applicant.
     */
    public function update(User $user, Applicant $applicant): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can delete the applicant.
     */
    public function delete(User $user, Applicant $applicant): bool
    {
        return $user->role === 'admin';
    }
}
