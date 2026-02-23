<?php

namespace App\Exports;

use App\Models\LeaveRequest;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class LeaveRequestsExport implements FromView
{
    use Exportable;

    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = LeaveRequest::with(['employee.user', 'leaveType', 'approvedBy']);

        // Apply filters
        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['employee_id'])) {
            $query->where('employee_id', $this->filters['employee_id']);
        }

        if (isset($this->filters['leave_type_id'])) {
            $query->where('leave_type_id', $this->filters['leave_type_id']);
        }

        if (isset($this->filters['start_date'])) {
            $query->where('start_date', '>=', $this->filters['start_date']);
        }

        if (isset($this->filters['end_date'])) {
            $query->where('end_date', '<=', $this->filters['end_date']);
        }

        $leaveRequests = $query->latest()->get();

        return view('exports.leave-requests', [
            'leaveRequests' => $leaveRequests,
            'exportedAt' => now()
        ]);
    }
}
