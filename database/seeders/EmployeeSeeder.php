<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all()->keyBy('code');
        $employees = User::where('role', 'employee')->get();
        $managers = User::whereIn('role', ['manager', 'hr_manager', 'admin'])->get();

        $positions = [
            'ENG' => ['Software Engineer', 'Senior Software Engineer', 'Tech Lead', 'Frontend Developer', 'Backend Developer', 'Full Stack Developer', 'DevOps Engineer', 'QA Engineer'],
            'HR' => ['HR Coordinator', 'HR Specialist', 'Recruiter', 'Training Coordinator'],
            'FIN' => ['Accountant', 'Financial Analyst', 'Senior Accountant', 'Finance Manager'],
            'MKT' => ['Marketing Coordinator', 'Content Writer', 'Social Media Manager', 'Marketing Manager', 'SEO Specialist'],
            'SLS' => ['Sales Representative', 'Account Executive', 'Business Development Manager', 'Sales Manager'],
            'OPS' => ['Operations Coordinator', 'Logistics Specialist', 'Operations Manager', 'Supply Chain Analyst'],
            'SUP' => ['Support Specialist', 'Senior Support Specialist', 'Support Team Lead', 'Customer Success Manager'],
            'RND' => ['Research Scientist', 'R&D Engineer', 'Innovation Manager', 'Product Researcher'],
        ];

        $employmentTypes = ['full_time', 'full_time', 'full_time', 'part_time', 'contract'];

        foreach ($employees as $index => $employee) {
            // Assign to a department
            $deptCodes = array_keys($positions);
            $deptCode = $deptCodes[$index % count($deptCodes)];
            $department = $departments->get($deptCode);

            // Assign a position
            $deptPositions = $positions[$deptCode] ?? ['Employee'];
            $position = $deptPositions[$index % count($deptPositions)];

            // Assign a manager
            $manager = $managers->random();

            // Calculate hire date (between 3 years ago and 1 month ago)
            $hireDate = now()->subMonths(rand(1, 36))->subDays(rand(1, 28));

            // Calculate salary based on position level
            $salary = rand(45000, 120000);

            Employee::create([
                'user_id' => $employee->id,
                'employee_id' => 'EMP-' . now()->year . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'department_id' => $department?->id,
                'position' => $position,
                'hire_date' => $hireDate,
                'employment_type' => $employmentTypes[array_rand($employmentTypes)],
                'status' => 'active',
                'salary' => $salary,
                'manager_id' => $manager->id,
                'office_location' => $department?->location,
                'work_schedule' => '9am-5pm',
                'probation_end_date' => $hireDate->copy()->addMonths(3),
                'emergency_contact_name' => 'Emergency Contact ' . ($index + 1),
                'emergency_contact_phone' => '+1 (555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'emergency_contact_relationship' => ['Spouse', 'Parent', 'Sibling', 'Friend'][array_rand(['Spouse', 'Parent', 'Sibling', 'Friend'])],
            ]);
        }
    }
}
