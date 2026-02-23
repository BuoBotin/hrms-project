<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DepartmentSeeder::class,
            LeaveTypeSeeder::class,
            EmployeeSeeder::class,
            HolidaySeeder::class,
            AttendanceSeeder::class,
            LeaveRequestSeeder::class,
            PayrollSeeder::class,
            EmployeeEnhancementSeeder::class,
            PerformanceSeeder::class,
            RecruitmentSeeder::class,
        ]);
    }
}
