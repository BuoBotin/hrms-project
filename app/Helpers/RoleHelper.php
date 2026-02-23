<?php

namespace App\Helpers;

use App\Models\User;

class RoleHelper
{
    /**
     * Role hierarchy - higher number means more permissions
     */
    public const ROLE_LEVELS = [
        'employee' => 1,
        'manager' => 2,
        'hr_manager' => 3,
        'admin' => 4,
    ];

    /**
     * Role display names
     */
    public const ROLE_NAMES = [
        'admin' => 'Administrator',
        'hr_manager' => 'HR Manager',
        'manager' => 'Manager',
        'employee' => 'Employee',
    ];

    /**
     * Role colors for UI
     */
    public const ROLE_COLORS = [
        'admin' => 'red',
        'hr_manager' => 'purple',
        'manager' => 'blue',
        'employee' => 'green',
    ];

    /**
     * Check if user has at least the specified role level.
     */
    public static function hasAtLeastRole(User $user, string $role): bool
    {
        $userLevel = self::ROLE_LEVELS[$user->role] ?? 0;
        $requiredLevel = self::ROLE_LEVELS[$role] ?? 0;

        return $userLevel >= $requiredLevel;
    }

    /**
     * Check if user is admin or HR manager.
     */
    public static function isAdminOrHR(User $user): bool
    {
        return in_array($user->role, ['admin', 'hr_manager']);
    }

    /**
     * Check if user can manage other users.
     */
    public static function canManageUsers(User $user): bool
    {
        return self::hasAtLeastRole($user, 'hr_manager');
    }

    /**
     * Check if user can manage payroll.
     */
    public static function canManagePayroll(User $user): bool
    {
        return self::hasAtLeastRole($user, 'hr_manager');
    }

    /**
     * Check if user can manage leave requests.
     */
    public static function canManageLeaves(User $user): bool
    {
        return self::hasAtLeastRole($user, 'manager');
    }

    /**
     * Check if user can view reports.
     */
    public static function canViewReports(User $user): bool
    {
        return self::hasAtLeastRole($user, 'manager');
    }

    /**
     * Check if user can manage settings.
     */
    public static function canManageSettings(User $user): bool
    {
        return self::hasAtLeastRole($user, 'admin');
    }

    /**
     * Get role display name.
     */
    public static function getRoleName(string $role): string
    {
        return self::ROLE_NAMES[$role] ?? $role;
    }

    /**
     * Get role color.
     */
    public static function getRoleColor(string $role): string
    {
        return self::ROLE_COLORS[$role] ?? 'gray';
    }

    /**
     * Get all roles.
     */
    public static function getAllRoles(): array
    {
        return array_keys(self::ROLE_LEVELS);
    }

    /**
     * Get roles with display names.
     */
    public static function getRolesWithOptions(): array
    {
        $roles = [];
        foreach (self::ROLE_LEVELS as $role => $level) {
            $roles[$role] = self::ROLE_NAMES[$role];
        }
        return $roles;
    }
}
