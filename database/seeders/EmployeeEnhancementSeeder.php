<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\EmployeeAsset;
use App\Models\EmergencyContact;
use App\Models\SalaryHistory;
use Illuminate\Database\Seeder;

class EmployeeEnhancementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::all();

        foreach ($employees as $employee) {
            // Add emergency contacts
            EmergencyContact::create([
                'employee_id' => $employee->id,
                'name' => 'Jane ' . $employee->user->name,
                'relationship' => 'Spouse',
                'phone' => '+1 (555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'email' => 'emergency' . $employee->id . '@example.com',
                'is_primary' => true,
                'priority' => 1,
            ]);

            EmergencyContact::create([
                'employee_id' => $employee->id,
                'name' => 'John ' . $employee->user->name . ' Sr.',
                'relationship' => 'Parent',
                'phone' => '+1 (555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                'is_primary' => false,
                'priority' => 2,
            ]);

            // Add salary history
            $hireDate = $employee->hire_date ?? now()->subYears(2);
            
            SalaryHistory::create([
                'employee_id' => $employee->id,
                'salary' => $employee->salary ?? 50000,
                'effective_date' => $hireDate,
                'reason' => 'initial',
                'notes' => 'Initial salary upon hiring',
            ]);

            // Add a salary increment after 1 year
            if ($hireDate->diffInYears(now()) >= 1) {
                SalaryHistory::create([
                    'employee_id' => $employee->id,
                    'salary' => ($employee->salary ?? 50000) * 1.1,
                    'effective_date' => $hireDate->copy()->addYear(),
                    'reason' => 'increment',
                    'notes' => 'Annual salary increment',
                ]);
            }

            // Add an asset
            $assetTypes = [
                ['name' => 'MacBook Pro 16"', 'tag' => 'LAPTOP', 'brand' => 'Apple', 'model' => 'M3 Max', 'value' => 2500],
                ['name' => 'Dell Monitor 27"', 'tag' => 'MONITOR', 'brand' => 'Dell', 'model' => 'U2720Q', 'value' => 500],
                ['name' => 'iPhone 15 Pro', 'tag' => 'PHONE', 'brand' => 'Apple', 'model' => '256GB', 'value' => 1200],
                ['name' => 'Office Chair', 'tag' => 'FURNITURE', 'brand' => 'Herman Miller', 'model' => 'Aeron', 'value' => 1500],
            ];

            $assetType = $assetTypes[array_rand($assetTypes)];
            
            EmployeeAsset::create([
                'employee_id' => $employee->id,
                'asset_name' => $assetType['name'],
                'asset_tag' => $assetType['tag'] . '-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT),
                'serial_number' => 'SN-' . rand(100000, 999999),
                'category' => strtolower($assetType['tag']),
                'brand' => $assetType['brand'],
                'model' => $assetType['model'],
                'assigned_date' => $hireDate->copy()->addDays(rand(1, 30)),
                'value' => $assetType['value'],
                'assigned_by' => 1, // Admin
            ]);
        }
    }
}
