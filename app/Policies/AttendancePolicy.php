<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
{
    /**
     * Determine if the user can view any attendance records.
     */
    public function viewAny(User $user): bool
    {
        // Admin, HR, and managers can view all attendance
        if (in_array($user->role, ['admin', 'hr_manager', 'manager'])) {
            return true;
        }
        
        // Employees can view attendance page (will filter to their own in controller)
        return $user->role === 'employee' && $user->employee !== null;
    }

    /**
     * Determine if the user can view the attendance.
     */
    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        if ($user->role === 'manager' && $user->id === $attendance->employee->manager_id) {
            return true;
        }

        return $user->id === $attendance->employee->user_id;
    }

    /**
     * Determine if the user can create attendance records.
     */
    public function create(User $user): bool
    {
        return true; // All employees can clock in/out
    }

    /**
     * Determine if the user can clock in.
     */
    public function clockIn(User $user): bool
    {
        return $user->employee !== null;
    }

    /**
     * Determine if the user can clock out.
     */
    public function clockOut(User $user): bool
    {
        return $user->employee !== null;
    }

    /**
     * Determine if the user can update the attendance.
     */
    public function update(User $user, Attendance $attendance): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can delete the attendance.
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can manage attendance (for managers).
     */
    public function manage(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }
}
