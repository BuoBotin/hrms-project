<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\EmployeeAsset;
use App\Models\User;

class EmployeeAssetPolicy
{
    public function viewAny(User $user, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function view(User $user, EmployeeAsset $asset, Employee $employee): bool
    {
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return true;
        }
        return $user->id === $employee->user_id;
    }

    public function create(User $user, Employee $employee): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    public function update(User $user, EmployeeAsset $asset, Employee $employee): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    public function delete(User $user, EmployeeAsset $asset, Employee $employee): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }
}
