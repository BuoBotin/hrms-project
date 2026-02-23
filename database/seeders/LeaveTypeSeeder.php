<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Annual Leave',
                'code' => 'ANNUAL',
                'description' => 'Paid annual leave for vacation and personal time',
                'days_per_year' => 20,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => true,
                'max_carry_over_days' => 5,
                'minimum_service_months' => 12,
            ],
            [
                'name' => 'Sick Leave',
                'code' => 'SICK',
                'description' => 'Paid leave for illness or medical appointments',
                'days_per_year' => 10,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 0,
            ],
            [
                'name' => 'Personal Leave',
                'code' => 'PERSONAL',
                'description' => 'Paid leave for personal matters',
                'days_per_year' => 5,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 6,
            ],
            [
                'name' => 'Maternity Leave',
                'code' => 'MATERNITY',
                'description' => 'Paid leave for childbirth and childcare',
                'days_per_year' => 90,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 12,
            ],
            [
                'name' => 'Paternity Leave',
                'code' => 'PATERNITY',
                'description' => 'Paid leave for new fathers',
                'days_per_year' => 10,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 12,
            ],
            [
                'name' => 'Bereavement Leave',
                'code' => 'BEREAVEMENT',
                'description' => 'Paid leave for loss of immediate family member',
                'days_per_year' => 5,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 0,
            ],
            [
                'name' => 'Unpaid Leave',
                'code' => 'UNPAID',
                'description' => 'Unpaid leave for extended time off',
                'days_per_year' => 30,
                'is_paid' => false,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 12,
            ],
            [
                'name' => 'Work From Home',
                'code' => 'WFH',
                'description' => 'Remote work arrangement',
                'days_per_year' => 24,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_over_allowed' => false,
                'max_carry_over_days' => 0,
                'minimum_service_months' => 3,
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::create($leaveType + ['is_active' => true]);
        }
    }
}
