<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();

        // Generate payroll for the last 3 months
        for ($monthOffset = 2; $monthOffset >= 0; $monthOffset--) {
            $payDate = now()->subMonths($monthOffset)->endOfMonth();
            $month = $payDate->month;
            $year = $payDate->year;

            foreach ($employees as $employee) {
                $basicSalary = $employee->salary ?? 50000;
                $monthlyBasic = $basicSalary / 12;

                // Calculate allowances (10-20% of basic)
                $allowances = $monthlyBasic * (rand(10, 20) / 100);

                // Random overtime (0-10% of basic)
                $overtimePay = rand(0, 100) > 70 ? $monthlyBasic * (rand(5, 10) / 100) : 0;

                // Random bonus (quarterly)
                $bonus = $month % 3 === 0 ? $monthlyBasic * 0.5 : 0;

                // Deductions (5-10% of basic)
                $deductions = $monthlyBasic * (rand(5, 10) / 100);

                // Tax (15-25% of gross)
                $grossPay = $monthlyBasic + $allowances + $overtimePay + $bonus;
                $tax = $grossPay * (rand(15, 25) / 100);

                $netPay = $grossPay - $deductions - $tax;

                Payroll::create([
                    'employee_id' => $employee->id,
                    'payroll_number' => 'PAY-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($employee->id, 5, '0', STR_PAD_LEFT),
                    'month' => $month,
                    'year' => $year,
                    'pay_period_start' => $payDate->copy()->startOfMonth()->toDateString(),
                    'pay_period_end' => $payDate->copy()->endOfMonth()->toDateString(),
                    'pay_date' => $payDate->toDateString(),
                    'basic_salary' => round($monthlyBasic, 2),
                    'allowances' => round($allowances, 2),
                    'overtime_pay' => round($overtimePay, 2),
                    'bonus' => round($bonus, 2),
                    'deductions' => round($deductions, 2),
                    'tax' => round($tax, 2),
                    'net_pay' => round($netPay, 2),
                    'status' => 'paid',
                    'processed_by' => 2, // HR Manager
                    'processed_at' => $payDate->copy()->subDays(2),
                    'allowance_breakdown' => json_encode([
                        'housing' => round($allowances * 0.5, 2),
                        'transport' => round($allowances * 0.3, 2),
                        'meal' => round($allowances * 0.2, 2),
                    ]),
                    'deduction_breakdown' => json_encode([
                        'insurance' => round($deductions * 0.6, 2),
                        'retirement' => round($deductions * 0.4, 2),
                    ]),
                ]);
            }
        }
    }
}
