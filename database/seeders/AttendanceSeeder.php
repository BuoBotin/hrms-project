<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $holidays = Holiday::where('is_active', true)->pluck('date')->map(fn($d) => $d->toDateString())->toArray();

        // Generate attendance for the last 60 days
        for ($day = 60; $day >= 0; $day--) {
            $date = now()->subDays($day);
            $dateString = $date->toDateString();
            $dayOfWeek = $date->dayOfWeek;

            // Skip weekends
            if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                continue;
            }

            // Check if holiday
            $isHoliday = in_array($dateString, $holidays);

            foreach ($employees as $employee) {
                // Random absence (5% chance)
                $isAbsent = rand(1, 100) <= 5;
                
                // Random late arrival (10% chance if not absent)
                $isLate = !$isAbsent && rand(1, 100) <= 10;

                if ($isHoliday) {
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'date' => $dateString,
                        'status' => 'holiday',
                    ]);
                } elseif ($isAbsent) {
                    Attendance::create([
                        'employee_id' => $employee->id,
                        'date' => $dateString,
                        'status' => 'absent',
                    ]);
                } else {
                    // Clock in time (8:30 AM to 9:30 AM, or later if late)
                    if ($isLate) {
                        $clockInHour = rand(9, 10);
                        $clockInMinute = rand(1, 59);
                    } else {
                        $clockInHour = rand(8, 9);
                        $clockInMinute = rand(0, 30);
                    }
                    $clockIn = sprintf('%02d:%02d:00', $clockInHour, $clockInMinute);

                    // Clock out time (5:00 PM to 7:00 PM)
                    $clockOutHour = rand(17, 19);
                    $clockOutMinute = rand(0, 59);
                    $clockOut = sprintf('%02d:%02d:00', $clockOutHour, $clockOutMinute);

                    // Calculate total hours
                    $clockInCarbon = \Carbon\Carbon::parse($clockIn);
                    $clockOutCarbon = \Carbon\Carbon::parse($clockOut);
                    $totalHours = round($clockInCarbon->diffInMinutes($clockOutCarbon) / 60, 2);

                    // Break time
                    $breakStart = '12:00:00';
                    $breakEnd = '13:00:00';

                    Attendance::create([
                        'employee_id' => $employee->id,
                        'date' => $dateString,
                        'clock_in' => $clockIn,
                        'clock_out' => $clockOut,
                        'break_start' => $breakStart,
                        'break_end' => $breakEnd,
                        'total_hours' => $totalHours - 1, // Subtract break hour
                        'status' => $isLate ? 'late' : 'present',
                        'clock_in_ip' => '192.168.1.' . rand(1, 254),
                        'clock_out_ip' => '192.168.1.' . rand(1, 254),
                    ]);
                }
            }
        }
    }
}
