<?php

namespace App\Policies;

use App\Models\Appraisal;
use App\Models\User;

class AppraisalPolicy
{
    /**
     * Determine if the user can view any appraisals.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view appraisals
    }

    /**
     * Determine if the user can view the appraisal.
     */
    public function view(User $user, Appraisal $appraisal): bool
    {
        // Employees can only view their own appraisals
        if ($user->role === 'employee') {
            return $user->employee && $user->employee->id === $appraisal->employee_id;
        }
        
        // Managers/HR can view all appraisals
        return true;
    }

    /**
     * Determine if the user can create appraisals.
     */
    public function create(User $user): bool
    {
        // Only managers and HR can create appraisals
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }

    /**
     * Determine if the user can update the appraisal.
     */
    public function update(User $user, Appraisal $appraisal): bool
    {
        // Only the reviewer or admin/HR can update
        if ($user->role === 'employee') {
            return false;
        }
        
        return $user->id === $appraisal->reviewer_id || in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can delete the appraisal.
     */
    public function delete(User $user, Appraisal $appraisal): bool
    {
        // Only admin and HR can delete, and only drafts
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can submit the appraisal.
     */
    public function submit(User $user, Appraisal $appraisal): bool
    {
        // Only the reviewer can submit
        return $user->id === $appraisal->reviewer_id;
    }

    /**
     * Determine if the user can acknowledge the appraisal.
     */
    public function acknowledge(User $user, Appraisal $appraisal): bool
    {
        // Only the employee can acknowledge
        return $user->id === $appraisal->employee->user_id;
    }
}
