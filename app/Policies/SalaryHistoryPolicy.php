<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\SalaryHistory;
use App\Models\User;

class SalaryHistoryPolicy
{
    public function viewAny(User $user, Employee $employee): bool
    {
        // Only admin and HR can view salary history
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    public function create(User $user, Employee $employee): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }
}
