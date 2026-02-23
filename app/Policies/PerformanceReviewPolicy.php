<?php

namespace App\Policies;

use App\Models\PerformanceReview;
use App\Models\User;

class PerformanceReviewPolicy
{
    /**
     * Determine if the user can view any performance reviews.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }

    /**
     * Determine if the user can view the performance review.
     */
    public function view(User $user, PerformanceReview $performanceReview): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Manager can view reviews for their subordinates
        if ($user->role === 'manager' && $user->id === $performanceReview->employee->manager_id) {
            return true;
        }

        // Employee can view their own review
        return $user->id === $performanceReview->employee->user_id;
    }

    /**
     * Determine if the user can create performance reviews.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }

    /**
     * Determine if the user can update the performance review.
     */
    public function update(User $user, PerformanceReview $performanceReview): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Reviewer can update their own review
        return $user->id === $performanceReview->reviewer_id;
    }

    /**
     * Determine if the user can delete the performance review.
     */
    public function delete(User $user, PerformanceReview $performanceReview): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can acknowledge the performance review.
     */
    public function acknowledge(User $user, PerformanceReview $performanceReview): bool
    {
        // Only the employee being reviewed can acknowledge
        return $user->id === $performanceReview->employee->user_id;
    }
}
