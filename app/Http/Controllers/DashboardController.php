<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin/HR Dashboard
        if ($user->role === 'admin' || $user->role === 'hr_manager') {
            return $this->adminDashboard($user);
        }

        // Manager Dashboard
        if ($user->role === 'manager') {
            return $this->managerDashboard($user);
        }

        // Employee Dashboard
        return $this->employeeDashboard($user);
    }

    /**
     * Admin/HR Dashboard.
     */
    private function adminDashboard($user)
    {
        // Statistics
        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = Attendance::where('date', today())
            ->whereIn('status', ['present', 'late', 'half_day'])
            ->count();
        $absentToday = Attendance::where('date', today())
            ->where('status', 'absent')
            ->count();
        $pendingLeaves = LeaveRequest::pending()->count();
        $onLeaveToday = Employee::where('status', 'on_leave')->count();

        // Department distribution
        $departmentStats = Department::withCount(['employees' => function ($query) {
            $query->where('status', 'active');
        }])
            ->where('is_active', true)
            ->get()
            ->map(fn($dept) => [
                'name' => $dept->name,
                'count' => $dept->employees_count,
            ]);

        // Recent leave requests
        $recentLeaveRequests = LeaveRequest::with(['employee.user', 'leaveType'])
            ->latest()
            ->limit(5)
            ->get();

        // Upcoming holidays
        $upcomingHolidays = Holiday::active()
            ->where('date', '>=', today())
            ->orderBy('date')
            ->limit(5)
            ->get();

        // Monthly attendance trend (last 6 months)
        $attendanceTrend = DB::table('attendances')
            ->selectRaw('DATE_FORMAT("%Y-%m", date) as month, 
                        COUNT(CASE WHEN status IN ("present", "late", "half_day") THEN 1 END) as present,
                        COUNT(CASE WHEN status = "absent" THEN 1 END) as absent')
            ->where('date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Headcount trend (last 6 months)
        $headcountTrend = Employee::selectRaw('DATE_FORMAT("%Y-%m", hire_date) as month, COUNT(*) as count')
            ->where('hire_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Recent activities
        $recentActivities = collect();
        
        // New employees this week
        $newEmployees = Employee::with('user')
            ->whereBetween('created_at', [now()->startOfWeek(), now()])
            ->limit(3)
            ->get();
        foreach ($newEmployees as $employee) {
            $recentActivities->push([
                'type' => 'new_employee',
                'title' => 'New employee joined',
                'description' => $employee->user->name . ' joined as ' . ($employee->position ?? 'Employee'),
                'created_at' => $employee->created_at,
            ]);
        }

        // Approved leaves this week
        $approvedLeaves = LeaveRequest::with(['employee.user', 'approvedBy'])
            ->where('status', 'approved')
            ->whereBetween('approved_at', [now()->startOfWeek(), now()])
            ->limit(3)
            ->get();
        foreach ($approvedLeaves as $leave) {
            $recentActivities->push([
                'type' => 'leave_approved',
                'title' => 'Leave approved',
                'description' => $leave->employee->user->name . "'s leave was approved",
                'created_at' => $leave->approved_at,
            ]);
        }

        $recentActivities = $recentActivities->sortByDesc('created_at')->take(5);

        return view('dashboard.admin', compact(
            'totalEmployees',
            'presentToday',
            'absentToday',
            'pendingLeaves',
            'onLeaveToday',
            'departmentStats',
            'recentLeaveRequests',
            'upcomingHolidays',
            'attendanceTrend',
            'headcountTrend',
            'recentActivities'
        ));
    }

    /**
     * Manager Dashboard.
     */
    private function managerDashboard($user)
    {
        // Get employees managed by this user
        $managedEmployees = Employee::where('manager_id', $user->id)->get();
        $managedEmployeeIds = $managedEmployees->pluck('id');

        // Statistics
        $totalTeamMembers = $managedEmployees->count();
        $presentToday = Attendance::where('date', today())
            ->whereIn('employee_id', $managedEmployeeIds)
            ->whereIn('status', ['present', 'late', 'half_day'])
            ->count();
        $pendingLeaves = LeaveRequest::whereIn('employee_id', $managedEmployeeIds)
            ->pending()
            ->count();

        // Team attendance today
        $teamAttendance = Attendance::where('date', today())
            ->whereIn('employee_id', $managedEmployeeIds)
            ->with('employee.user')
            ->get();

        // Pending leave approvals
        $pendingLeaveRequests = LeaveRequest::whereIn('employee_id', $managedEmployeeIds)
            ->pending()
            ->with(['employee.user', 'leaveType'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.manager', compact(
            'totalTeamMembers',
            'presentToday',
            'pendingLeaves',
            'teamAttendance',
            'pendingLeaveRequests'
        ));
    }

    /**
     * Employee Dashboard.
     */
    private function employeeDashboard($user)
    {
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('profile.edit');
        }

        // Leave balance
        $leaveBalance = $this->calculateLeaveBalance($employee);

        // Today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->where('date', today())
            ->first();

        // Attendance summary for current month
        $monthlyAttendance = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $presentDays = $monthlyAttendance->get('present', 0) + $monthlyAttendance->get('late', 0);
        $absentDays = $monthlyAttendance->get('absent', 0);
        $leaveDays = $monthlyAttendance->get('on_leave', 0);

        // Recent leave requests
        $recentLeaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->with('leaveType')
            ->latest()
            ->limit(5)
            ->get();

        // Upcoming holidays
        $upcomingHolidays = Holiday::active()
            ->where('date', '>=', today())
            ->orderBy('date')
            ->limit(3)
            ->get();

        // Latest payroll
        $latestPayroll = Payroll::where('employee_id', $employee->id)
            ->where('status', 'paid')
            ->latest('pay_date')
            ->first();

        return view('dashboard.employee', compact(
            'employee',
            'leaveBalance',
            'todayAttendance',
            'presentDays',
            'absentDays',
            'leaveDays',
            'recentLeaveRequests',
            'upcomingHolidays',
            'latestPayroll'
        ));
    }

    /**
     * Calculate leave balance for an employee.
     */
    private function calculateLeaveBalance($employee)
    {
        $leaveTypes = \App\Models\LeaveType::active()->get();
        $balance = [];

        foreach ($leaveTypes as $leaveType) {
            $totalDays = $leaveType->days_per_year;
            
            $usedDays = LeaveRequest::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveType->id)
                ->where('status', 'approved')
                ->whereYear('start_date', now()->year)
                ->sum('total_days');

            $balance[] = [
                'leave_type' => $leaveType,
                'total' => $totalDays,
                'used' => $usedDays,
                'remaining' => max(0, $totalDays - $usedDays),
            ];
        }

        return $balance;
    }
}
