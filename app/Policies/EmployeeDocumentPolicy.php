<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\User;

class EmployeeDocumentPolicy
{
    public function viewAny(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function view(User $user, EmployeeDocument $document, Employee $employee): bool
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

    public function delete(User $user, EmployeeDocument $document, Employee $employee): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }
}
