<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'code' => 'ENG',
                'description' => 'Software Development and Engineering',
                'location' => 'Building A, Floor 3',
                'budget' => '500000',
            ],
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Human Resources Management',
                'location' => 'Building B, Floor 1',
                'budget' => '150000',
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Finance and Accounting',
                'location' => 'Building A, Floor 2',
                'budget' => '200000',
            ],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
                'description' => 'Marketing and Communications',
                'location' => 'Building B, Floor 2',
                'budget' => '250000',
            ],
            [
                'name' => 'Sales',
                'code' => 'SLS',
                'description' => 'Sales and Business Development',
                'location' => 'Building A, Floor 1',
                'budget' => '300000',
            ],
            [
                'name' => 'Operations',
                'code' => 'OPS',
                'description' => 'Operations and Logistics',
                'location' => 'Building C, Floor 1',
                'budget' => '350000',
            ],
            [
                'name' => 'Customer Support',
                'code' => 'SUP',
                'description' => 'Customer Support and Success',
                'location' => 'Building B, Floor 3',
                'budget' => '180000',
            ],
            [
                'name' => 'Research & Development',
                'code' => 'RND',
                'description' => 'Research and Development',
                'location' => 'Building A, Floor 4',
                'budget' => '400000',
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept + ['is_active' => true]);
        }

        // Assign managers to departments
        $hrManager = User::where('role', 'hr_manager')->first();
        $engineeringManager = User::where('role', 'manager')->first();
        
        if ($hrManager) {
            Department::where('code', 'HR')->update(['manager_id' => $hrManager->id]);
        }
        
        if ($engineeringManager) {
            Department::where('code', 'ENG')->update(['manager_id' => $engineeringManager->id]);
        }
    }
}
