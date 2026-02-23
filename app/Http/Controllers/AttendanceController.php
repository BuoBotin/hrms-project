<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * Display attendance listing.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);
        
        $user = $request->user();
        $query = Attendance::with(['employee.user']);
        
        // If employee, only show their own attendance
        if ($user->role === 'employee') {
            $employee = $user->employee;
            if (!$employee) {
                return redirect()->route('dashboard')
                    ->with('error', 'Employee profile not found.');
            }
            $query->where('employee_id', $employee->id);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        } else {
            $query->where('date', today());
        }

        // Filter by employee (only for non-employees)
        if ($request->filled('employee_id') && $user->role !== 'employee') {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by status (only for non-employees)
        if ($request->filled('status') && $user->role !== 'employee') {
            $query->where('status', $request->status);
        }

        // Filter by department (only for non-employees)
        if ($request->filled('department_id') && $user->role !== 'employee') {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $attendances = $query->latest('clock_in')->paginate(20)->withQueryString();
        $employees = Employee::active()->with('user')->get();
        $departments = \App\Models\Department::active()->get();

        // Summary for the selected date
        $selectedDate = $request->date ?? today()->toDateString();
        $summary = Attendance::where('date', $selectedDate)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return view('attendance.index', compact('attendances', 'employees', 'departments', 'summary', 'selectedDate'));
    }

    /**
     * Display clock in/out page.
     */
    public function clock(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        // Today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        // Check if today is a holiday
        $isHoliday = Holiday::where('date', today())->exists();

        // Check if employee is on approved leave today
        $onLeave = LeaveRequest::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('start_date', '<=', today())
            ->where('end_date', '>=', today())
            ->exists();

        // Recent attendance history
        $recentAttendance = Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(7)
            ->get();

        // Monthly summary
        $monthlySummary = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return view('attendance.clock', compact(
            'employee',
            'todayAttendance',
            'isHoliday',
            'onLeave',
            'recentAttendance',
            'monthlySummary'
        ));
    }

    /**
     * Clock in.
     */
    public function clockIn(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json(['error' => 'Employee profile not found. Please contact HR.'], 404);
        }

        // Check if already clocked in
        $existing = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if ($existing) {
            return response()->json([
                'error' => 'Already clocked in today at ' . \Carbon\Carbon::parse($existing->clock_in)->format('h:i A')
            ], 400);
        }

        // Check if holiday
        $isHoliday = Holiday::where('date', today())->exists();
        $status = $isHoliday ? 'holiday' : 'present';

        // Check if late (assuming 9:00 AM is the start time)
        $now = now();
        if ($now->hour >= 9 && $now->minute > 0 && !$isHoliday) {
            $status = 'late';
        }

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'date' => today(),
            'clock_in' => $now->format('H:i:s'),
            'clock_in_ip' => $request->ip(),
            'status' => $status,
        ]);

        return response()->json([
            'success' => true,
            'message' => $isHoliday 
                ? 'Clocked in successfully (Holiday)' 
                : ($status === 'late' ? 'Clocked in successfully (Late arrival)' : 'Clocked in successfully!'),
            'clock_in' => $now->format('H:i:s'),
            'clock_in_formatted' => $now->format('h:i A'),
            'status' => $status,
        ]);
    }

    /**
     * Clock out.
     */
    public function clockOut(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return response()->json(['error' => 'Employee profile not found. Please contact HR.'], 404);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        if (!$attendance) {
            return response()->json(['error' => 'No clock-in record found for today. Please clock in first.'], 400);
        }

        if ($attendance->clock_out) {
            return response()->json([
                'error' => 'Already clocked out today at ' . \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A')
            ], 400);
        }

        $now = now();
        $attendance->update([
            'clock_out' => $now->format('H:i:s'),
            'clock_out_ip' => $request->ip(),
        ]);

        // Calculate total hours
        $clockIn = \Carbon\Carbon::parse($attendance->clock_in);
        $clockOut = \Carbon\Carbon::parse($now);
        $totalHours = round($clockIn->diffInMinutes($clockOut) / 60, 2);

        $attendance->update(['total_hours' => $totalHours]);

        return response()->json([
            'success' => true,
            'message' => 'Clocked out successfully! Have a great day.',
            'clock_out' => $now->format('H:i:s'),
            'clock_out_formatted' => $now->format('h:i A'),
            'total_hours' => $totalHours,
        ]);
    }

    /**
     * Display attendance calendar.
     */
    public function calendar(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found.');
        }

        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // Get attendance for the month
        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy('date');

        // Get holidays for the month
        $holidays = Holiday::active()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get()
            ->keyBy('date');

        // Generate calendar days
        $firstDay = \Carbon\Carbon::create($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $startDay = $firstDay->copy()->startOfWeek();
        $endDay = $lastDay->copy()->endOfWeek();

        $calendarDays = [];
        $currentDay = $startDay->copy();

        while ($currentDay <= $endDay) {
            $date = $currentDay->toDateString();
            $attendance = $attendances->get($date);
            $holiday = $holidays->get($date);

            $calendarDays[] = [
                'date' => $date,
                'day' => $currentDay->day,
                'month' => $currentDay->month,
                'year' => $currentDay->year,
                'is_current_month' => $currentDay->month == $month,
                'is_today' => $currentDay->isToday(),
                'attendance' => $attendance,
                'holiday' => $holiday,
                'day_name' => $currentDay->shortDayName,
            ];

            $currentDay->addDay();
        }

        return view('attendance.calendar', compact('calendarDays', 'month', 'year', 'employee'));
    }

    /**
     * Update attendance record.
     */
    public function update(Request $request, Attendance $attendance)
    {
        $this->authorize('update', $attendance);

        $validated = $request->validate([
            'clock_in' => ['nullable', 'date_format:H:i:s'],
            'clock_out' => ['nullable', 'date_format:H:i:s'],
            'status' => ['nullable', 'in:present,absent,late,half_day,holiday,on_leave'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $attendance->update($validated);

        // Recalculate total hours if both clock in and out are present
        if ($attendance->clock_in && $attendance->clock_out) {
            $clockIn = \Carbon\Carbon::parse($attendance->clock_in);
            $clockOut = \Carbon\Carbon::parse($attendance->clock_out);
            $totalHours = round($clockIn->diffInMinutes($clockOut) / 60, 2);
            $attendance->update(['total_hours' => $totalHours]);
        }

        return back()->with('success', 'Attendance updated successfully.');
    }

    /**
     * Delete attendance record.
     */
    public function destroy(Attendance $attendance)
    {
        $this->authorize('delete', $attendance);

        $attendance->delete();

        return back()->with('success', 'Attendance record deleted.');
    }
}
