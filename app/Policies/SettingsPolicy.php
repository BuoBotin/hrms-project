<?php

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;

class SettingsPolicy
{
    /**
     * Determine if the user can view any settings.
     * Only admin and HR manager can access settings.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Determine if the user can update settings.
     * Only admin can update settings.
     */
    public function update(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can create settings.
     * Only admin can create settings.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete settings.
     * Only admin can delete settings.
     */
    public function delete(User $user): bool
    {
        return $user->role === 'admin';
    }
}
