<?php

namespace App\Policies;

use App\Models\EmergencyContact;
use App\Models\Employee;
use App\Models\User;

class EmergencyContactPolicy
{
    public function viewAny(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function create(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function update(User $user, EmergencyContact $contact, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function delete(User $user, EmergencyContact $contact, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }
}
