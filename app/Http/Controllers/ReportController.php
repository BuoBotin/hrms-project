<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports dashboard.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        // Date range filter
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        // Department filter
        $departmentId = $request->get('department_id');

        // Attendance Summary
        $attendanceSummary = $this->getAttendanceSummary($startDate, $endDate, $departmentId);

        // Leave Summary
        $leaveSummary = $this->getLeaveSummary($startDate, $endDate, $departmentId);

        // Department Headcount
        $departmentHeadcount = Department::withCount(['employees' => function ($query) {
            $query->where('status', 'active');
        }])
            ->where('is_active', true)
            ->get()
            ->map(fn($dept) => [
                'name' => $dept->name,
                'count' => $dept->employees_count,
            ]);

        // Monthly Payroll Summary
        $payrollSummary = $this->getPayrollSummary($startDate, $endDate);

        // Employee Turnover
        $turnoverData = $this->getTurnoverData($startDate, $endDate);

        // Attendance Trend Chart Data
        $attendanceTrend = $this->getAttendanceTrend($startDate, $endDate);

        return view('reports.index', compact(
            'attendanceSummary',
            'leaveSummary',
            'departmentHeadcount',
            'payrollSummary',
            'turnoverData',
            'attendanceTrend',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get attendance summary.
     */
    private function getAttendanceSummary($startDate, $endDate, $departmentId = null)
    {
        $query = Attendance::whereBetween('date', [$startDate, $endDate]);

        if ($departmentId) {
            $query->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        $summary = $query->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $totalDays = $summary->sum();

        return [
            'present' => ($summary->get('present', 0) + $summary->get('late', 0) + $summary->get('half_day', 0)),
            'absent' => $summary->get('absent', 0),
            'on_leave' => $summary->get('on_leave', 0),
            'holiday' => $summary->get('holiday', 0),
            'total' => $totalDays,
            'attendance_rate' => $totalDays > 0 
                ? round((($summary->get('present', 0) + $summary->get('late', 0)) / $totalDays) * 100, 1) 
                : 0,
        ];
    }

    /**
     * Get leave summary.
     */
    private function getLeaveSummary($startDate, $endDate, $departmentId = null)
    {
        $query = LeaveRequest::whereBetween('start_date', [$startDate, $endDate]);

        if ($departmentId) {
            $query->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        $summary = $query->selectRaw('status, COUNT(*) as count, SUM(total_days) as total_days')
            ->groupBy('status')
            ->get()
            ->pluck('total_days', 'status');

        return [
            'pending' => $query->pending()->count(),
            'approved' => (int) $summary->get('approved', 0),
            'rejected' => (int) $summary->get('rejected', 0),
            'total_days_taken' => (int) $summary->get('approved', 0),
        ];
    }

    /**
     * Get payroll summary.
     */
    private function getPayrollSummary($startDate, $endDate)
    {
        $query = Payroll::whereBetween('pay_date', [$startDate, $endDate]);

        return [
            'total_payroll' => $query->sum('net_pay'),
            'total_basic' => $query->sum('basic_salary'),
            'total_allowances' => $query->sum('allowances'),
            'total_deductions' => $query->sum('deductions'),
            'total_tax' => $query->sum('tax'),
            'employees_paid' => $query->where('status', 'paid')->count(),
            'pending' => $query->where('status', 'draft')->count(),
        ];
    }

    /**
     * Get turnover data.
     */
    private function getTurnoverData($startDate, $endDate)
    {
        $startEmployees = Employee::where('hire_date', '<', $startDate)
            ->where(function ($q) use ($startDate) {
                $q->whereNull('termination_date')
                  ->orWhere('termination_date', '>=', $startDate);
            })
            ->count();

        $newHires = Employee::whereBetween('hire_date', [$startDate, $endDate])->count();
        
        $terminations = Employee::whereBetween('termination_date', [$startDate, $endDate])->count();

        $endEmployees = Employee::where('status', 'active')->count();

        $turnoverRate = $startEmployees > 0 
            ? round(($terminations / $startEmployees) * 100, 2) 
            : 0;

        return [
            'start_count' => $startEmployees,
            'new_hires' => $newHires,
            'terminations' => $terminations,
            'end_count' => $endEmployees,
            'turnover_rate' => $turnoverRate,
        ];
    }

    /**
     * Get attendance trend for chart.
     */
    private function getAttendanceTrend($startDate, $endDate)
    {
        $data = Attendance::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('date,
                        COUNT(CASE WHEN status IN ("present", "late") THEN 1 END) as present,
                        COUNT(CASE WHEN status = "absent" THEN 1 END) as absent,
                        COUNT(CASE WHEN status = "on_leave" THEN 1 END) as on_leave')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $data->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))->toArray(),
            'present' => $data->pluck('present')->toArray(),
            'absent' => $data->pluck('absent')->toArray(),
            'on_leave' => $data->pluck('on_leave')->toArray(),
        ];
    }

    /**
     * Generate employee report.
     */
    public function employeeReport(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        $employees = Employee::with(['user', 'department'])
            ->where('status', 'active')
            ->get();

        return view('reports.employee-report', compact('employees'));
    }

    /**
     * Generate leave report.
     */
    public function leaveReport(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $leaveRequests = LeaveRequest::with(['employee.user', 'leaveType', 'approvedBy'])
            ->whereBetween('start_date', [$startDate, $endDate])
            ->latest()
            ->get();

        return view('reports.leave-report', compact('leaveRequests', 'startDate', 'endDate'));
    }

    /**
     * Generate payroll report.
     */
    public function payrollReport(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $payrolls = Payroll::with(['employee.user'])
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        return view('reports.payroll-report', compact('payrolls', 'month', 'year'));
    }
}
