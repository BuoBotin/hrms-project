<?php

namespace App\Policies;

use App\Models\Goal;
use App\Models\User;

class GoalPolicy
{
    /**
     * Determine if the user can view any goals.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view goals
    }

    /**
     * Determine if the user can view the goal.
     */
    public function view(User $user, Goal $goal): bool
    {
        // Employees can only view their own goals
        if ($user->role === 'employee') {
            return $user->employee && $user->employee->id === $goal->employee_id;
        }
        
        // Managers/HR can view all goals
        return true;
    }

    /**
     * Determine if the user can create goals.
     */
    public function create(User $user): bool
    {
        // Only managers and HR can create goals
        return in_array($user->role, ['admin', 'hr_manager', 'manager']);
    }

    /**
     * Determine if the user can update the goal.
     */
    public function update(User $user, Goal $goal): bool
    {
        // Employees cannot update goals
        if ($user->role === 'employee') {
            return false;
        }
        
        // Managers/HR can update any goal
        return true;
    }

    /**
     * Determine if the user can delete the goal.
     */
    public function delete(User $user, Goal $goal): bool
    {
        // Only admin and HR can delete goals
        return in_array($user->role, ['admin', 'hr_manager']);
    }
}
