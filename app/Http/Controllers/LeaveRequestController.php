<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Exports\LeaveRequestsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaveRequestController extends Controller
{
    /**
     * Display a listing of leave requests.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $query = LeaveRequest::with(['employee.user', 'leaveType', 'approvedBy']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by leave type
        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }

        $leaveRequests = $query->latest()->paginate(15)->withQueryString();
        $employees = Employee::active()->get();
        $leaveTypes = LeaveType::active()->get();

        return view('leaves.index', compact('leaveRequests', 'employees', 'leaveTypes'));
    }

    /**
     * Display pending leave requests for approval.
     */
    public function approval(Request $request)
    {
        $user = $request->user();

        $query = LeaveRequest::with(['employee.user', 'leaveType'])
            ->pending();

        // If manager, only show requests from their subordinates
        if ($user->role === 'manager') {
            $query->whereHas('employee', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            });
        }

        $pendingRequests = $query->latest()->paginate(15);

        return view('leaves.approval', compact('pendingRequests'));
    }

    /**
     * Display employee's own leave requests.
     */
    public function myRequests(Request $request)
    {
        $user = $request->user();
        
        // If user is admin, HR, or manager, redirect to general leave requests
        if ($user->role !== 'employee') {
            return redirect()->route('leaves.index')
                ->with('info', 'Viewing all leave requests. Use the Leave Requests menu for management.');
        }
        
        // Explicitly query for employee record
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found. Please contact HR to create your employee record.');
        }

        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->with('leaveType')
            ->latest()
            ->paginate(15);

        // Calculate leave balance
        $leaveBalance = $this->calculateLeaveBalance($employee);

        return view('leaves.my-requests', compact('leaveRequests', 'leaveBalance'));
    }

    /**
     * Show the form for creating a new leave request.
     */
    public function create()
    {
        $this->authorize('create', LeaveRequest::class);

        // Explicitly query for employee record
        $employee = Employee::where('user_id', auth()->id())->first();

        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found. Please contact HR.');
        }

        $leaveTypes = LeaveType::active()->get();
        $leaveBalance = $this->calculateLeaveBalance($employee);

        return view('leaves.create', compact('leaveTypes', 'leaveBalance'));
    }

    /**
     * Store a newly created leave request.
     */
    public function store(Request $request)
    {
        $this->authorize('create', LeaveRequest::class);

        $employee = $request->user()->employee;

        if (!$employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $validator = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
            'handover_notes' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'max:5120'], // 5MB
        ]);

        // Calculate total days
        $startDate = \Carbon\Carbon::parse($validator['start_date']);
        $endDate = \Carbon\Carbon::parse($validator['end_date']);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Handle attachment
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave-attachments', 'public');
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $validator['leave_type_id'],
            'start_date' => $validator['start_date'],
            'end_date' => $validator['end_date'],
            'total_days' => $totalDays,
            'reason' => $validator['reason'],
            'handover_notes' => $validator['handover_notes'] ?? null,
            'attachment_path' => $attachmentPath,
        ]);

        // Send notification to managers and HR
        $leaveRequest = LeaveRequest::latest()->first();
        $managers = User::whereIn('role', ['admin', 'hr_manager', 'manager'])->get();
        
        foreach ($managers as $manager) {
            $manager->notify(new \App\Notifications\LeaveRequestSubmitted($leaveRequest));
        }

        return redirect()->route('leaves.my-requests')
            ->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Display the specified leave request.
     */
    public function show(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);

        $leaveRequest->load(['employee.user', 'leaveType', 'approvedBy']);

        return view('leaves.show', compact('leaveRequest'));
    }

    /**
     * Approve a leave request.
     */
    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        $this->authorize('approve', $leaveRequest);

        $request->validate([
            'approval_remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'approval_remarks' => $request->approval_remarks,
        ]);

        // Update employee status if it's a long leave
        if ($leaveRequest->total_days >= 5) {
            $leaveRequest->employee->update(['status' => 'on_leave']);
        }

        // Send notification to employee
        $leaveRequest->employee->user->notify(new \App\Notifications\LeaveRequestApproved($leaveRequest));

        return back()->with('success', 'Leave request approved successfully.');
    }

    /**
     * Reject a leave request.
     */
    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $this->authorize('reject', $leaveRequest);

        $request->validate([
            'approval_remarks' => ['required', 'string', 'max:500'],
        ]);

        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'approval_remarks' => $request->approval_remarks,
        ]);

        // Send notification to employee
        $leaveRequest->employee->user->notify(new \App\Notifications\LeaveRequestRejected($leaveRequest));

        return back()->with('success', 'Leave request rejected.');
    }

    /**
     * Cancel a leave request.
     */
    public function cancel(LeaveRequest $leaveRequest)
    {
        $this->authorize('update', $leaveRequest);

        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $leaveRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Leave request cancelled.');
    }

    /**
     * Delete a leave request.
     */
    public function destroy(LeaveRequest $leaveRequest)
    {
        $this->authorize('delete', $leaveRequest);

        // Delete attachment if exists
        if ($leaveRequest->attachment_path) {
            Storage::disk('public')->delete($leaveRequest->attachment_path);
        }

        $leaveRequest->delete();

        return back()->with('success', 'Leave request deleted.');
    }

    /**
     * Calculate leave balance for an employee.
     */
    private function calculateLeaveBalance(Employee $employee)
    {
        $leaveTypes = LeaveType::active()->get();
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

    /**
     * Export leave requests to Excel.
     */
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $filters = $request->only(['status', 'employee_id', 'leave_type_id', 'start_date', 'end_date']);

        return Excel::download(new LeaveRequestsExport($filters), 
            'leave-requests-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export leave requests to CSV.
     */
    public function exportCsv(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $filters = $request->only(['status', 'employee_id', 'leave_type_id', 'start_date', 'end_date']);

        return Excel::download(new LeaveRequestsExport($filters), 
            'leave-requests-' . now()->format('Y-m-d') . '.csv', 
            \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Export leave requests to PDF.
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $query = LeaveRequest::with(['employee.user', 'leaveType', 'approvedBy']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->filled('start_date')) {
            $query->where('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('end_date', '<=', $request->end_date);
        }

        $leaveRequests = $query->latest()->get();

        $pdf = Pdf::loadView('exports.leave-requests-pdf', [
            'leaveRequests' => $leaveRequests,
            'exportedAt' => now()
        ]);

        return $pdf->download('leave-requests-' . now()->format('Y-m-d') . '.pdf');
    }
}
