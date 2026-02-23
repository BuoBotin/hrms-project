<?php

namespace App\Policies;

use App\Models\Payroll;
use App\Models\User;

class PayrollPolicy
{
    /**
     * Determine if the user can view any payrolls.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can view the payroll.
     */
    public function view(User $user, Payroll $payroll): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        // Employee can only view their own payroll
        return $user->id === $payroll->employee->user_id;
    }

    /**
     * Determine if the user can create payrolls.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can update the payroll.
     */
    public function update(User $user, Payroll $payroll): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can process the payroll.
     */
    public function process(User $user, Payroll $payroll): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can delete the payroll.
     */
    public function delete(User $user, Payroll $payroll): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can download payslip.
     */
    public function downloadPayslip(User $user, Payroll $payroll): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }

        return $user->id === $payroll->employee->user_id;
    }
}
