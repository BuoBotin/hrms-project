<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $leaveTypes = LeaveType::active()->get();
        $approvers = User::whereIn('role', ['admin', 'hr_manager', 'manager'])->get();

        $statuses = ['approved', 'approved', 'approved', 'pending', 'rejected'];

        foreach ($employees as $employee) {
            // Generate 1-5 leave requests per employee
            $numRequests = rand(1, 5);

            for ($i = 0; $i < $numRequests; $i++) {
                $leaveType = $leaveTypes->random();
                $status = $statuses[array_rand($statuses)];

                // Generate date range
                $startDate = now()->subDays(rand(1, 90));
                $endDate = $startDate->copy()->addDays(rand(1, min($leaveType->days_per_year, 10)));
                $totalDays = $startDate->diffInDays($endDate) + 1;

                $request = LeaveRequest::create([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'total_days' => $totalDays,
                    'reason' => $this->generateReason($leaveType),
                    'status' => $status,
                    'handover_notes' => rand(1, 100) > 50 ? 'Handed over tasks to team member. Available on email for emergencies.' : null,
                ]);

                // Set approval info for non-pending requests
                if ($status !== 'pending') {
                    $approver = $approvers->random();
                    $request->update([
                        'approved_by' => $approver->id,
                        'approved_at' => $startDate->copy()->subDays(rand(1, 5)),
                        'approval_remarks' => $status === 'approved' 
                            ? 'Approved. Enjoy your time off!' 
                            : 'Unable to approve due to project deadlines. Please reschedule.',
                    ]);
                }
            }
        }
    }

    /**
     * Generate a reason based on leave type.
     */
    private function generateReason($leaveType): string
    {
        $reasons = [
            'ANNUAL' => [
                'Family vacation planned during school holidays',
                'Personal travel to visit family',
                'Rest and relaxation break',
                'Attending a family wedding',
            ],
            'SICK' => [
                'Medical appointment scheduled',
                'Feeling unwell, need rest',
                'Doctor recommended rest',
                'Flu symptoms, need to recover',
            ],
            'PERSONAL' => [
                'Personal matters to attend to',
                'Home renovation work',
                'Family emergency',
                'Personal appointment',
            ],
            'MATERNITY' => [
                'Maternity leave for childbirth',
            ],
            'PATERNITY' => [
                'Paternity leave for newborn',
            ],
            'BEREAVEMENT' => [
                'Loss of family member',
                'Attending funeral service',
            ],
            'UNPAID' => [
                'Extended personal time off',
                'Sabbatical for personal development',
            ],
            'WFH' => [
                'Working from home due to personal reasons',
                'Remote work arrangement',
            ],
        ];

        $typeReasons = $reasons[$leaveType->code] ?? ['Personal reasons'];
        return $typeReasons[array_rand($typeReasons)];
    }
}
