<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    /**
     * Determine if the user can view any leave requests.
     */
    public function viewAny(User $user): bool
    {
        return true; // All users can view their own leave requests
    }

    /**
     * Determine if the user can view the leave request.
     */
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        if ($user->role === 'manager' && $user->id === $leaveRequest->employee->manager_id) {
            return true;
        }

        return $user->id === $leaveRequest->employee->user_id;
    }

    /**
     * Determine if the user can create leave requests.
     */
    public function create(User $user): bool
    {
        return $user->employee !== null;
    }

    /**
     * Determine if the user can update the leave request.
     */
    public function update(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Only allow update if pending and owned by user
        return $leaveRequest->status === 'pending' && $user->id === $leaveRequest->employee->user_id;
    }

    /**
     * Determine if the user can approve the leave request.
     */
    public function approve(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Manager can approve if they manage the employee
        if ($user->role === 'manager' && $user->id === $leaveRequest->employee->manager_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine if the user can reject the leave request.
     */
    public function reject(User $user, LeaveRequest $leaveRequest): bool
    {
        return $this->approve($user, $leaveRequest);
    }

    /**
     * Determine if the user can delete the leave request.
     */
    public function delete(User $user, LeaveRequest $leaveRequest): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Only allow delete if pending and owned by user
        return $leaveRequest->status === 'pending' && $user->id === $leaveRequest->employee->user_id;
    }
}
