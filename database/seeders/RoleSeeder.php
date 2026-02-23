<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@hrms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+1 (555) 000-0001',
            'email_verified_at' => now(),
        ]);

        // HR Manager
        User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.hr@hrms.com',
            'password' => Hash::make('password'),
            'role' => 'hr_manager',
            'is_active' => true,
            'phone' => '+1 (555) 000-0002',
            'email_verified_at' => now(),
        ]);

        // Managers
        User::create([
            'name' => 'Michael Chen',
            'email' => 'michael.chen@hrms.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
            'phone' => '+1 (555) 000-0003',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Emily Davis',
            'email' => 'emily.davis@hrms.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'is_active' => true,
            'phone' => '+1 (555) 000-0004',
            'email_verified_at' => now(),
        ]);

        // Employees
        $employees = [
            ['name' => 'John Doe', 'email' => 'john.doe@hrms.com'],
            ['name' => 'Jane Smith', 'email' => 'jane.smith@hrms.com'],
            ['name' => 'Robert Wilson', 'email' => 'robert.wilson@hrms.com'],
            ['name' => 'Lisa Anderson', 'email' => 'lisa.anderson@hrms.com'],
            ['name' => 'David Brown', 'email' => 'david.brown@hrms.com'],
            ['name' => 'Maria Garcia', 'email' => 'maria.garcia@hrms.com'],
            ['name' => 'James Taylor', 'email' => 'james.taylor@hrms.com'],
            ['name' => 'Jennifer Martinez', 'email' => 'jennifer.martinez@hrms.com'],
            ['name' => 'William Thomas', 'email' => 'william.thomas@hrms.com'],
            ['name' => 'Linda Jackson', 'email' => 'linda.jackson@hrms.com'],
            ['name' => 'Christopher White', 'email' => 'christopher.white@hrms.com'],
            ['name' => 'Patricia Harris', 'email' => 'patricia.harris@hrms.com'],
            ['name' => 'Daniel Lee', 'email' => 'daniel.lee@hrms.com'],
            ['name' => 'Barbara Clark', 'email' => 'barbara.clark@hrms.com'],
            ['name' => 'Matthew Lewis', 'email' => 'matthew.lewis@hrms.com'],
        ];

        foreach ($employees as $employee) {
            User::create([
                'name' => $employee['name'],
                'email' => $employee['email'],
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'phone' => '+1 (555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'email_verified_at' => now(),
            ]);
        }
    }
}
