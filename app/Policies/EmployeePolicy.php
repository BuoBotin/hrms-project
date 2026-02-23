<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    /**
     * Determine if the user can view any employees.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }

    /**
     * Determine if the user can view the employee.
     */
    public function view(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        if ($user->role === 'manager' && $user->id === $employee->manager_id) {
            return true;
        }

        return $user->id === $employee->user_id;
    }

    /**
     * Determine if the user can create employees.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can update the employee.
     */
    public function update(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        return $user->id === $employee->user_id;
    }

    /**
     * Determine if the user can delete the employee.
     */
    public function delete(User $user, Employee $employee): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can manage employee documents.
     */
    public function manageDocuments(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        return $user->id === $employee->user_id;
    }
}
