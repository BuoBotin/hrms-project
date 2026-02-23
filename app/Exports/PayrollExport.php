<?php

namespace App\Exports;

use App\Models\Payroll;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

class PayrollExport implements FromView
{
    use Exportable;

    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function view(): View
    {
        $query = Payroll::with(['employee.user']);

        // Apply filters
        if (isset($this->filters['month']) && isset($this->filters['year'])) {
            $query->where('month', $this->filters['month'])
                  ->where('year', $this->filters['year']);
        }

        if (isset($this->filters['employee_id'])) {
            $query->where('employee_id', $this->filters['employee_id']);
        }

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['department_id'])) {
            $query->whereHas('employee', function ($q) use ($this->filters) {
                $q->where('department_id', $this->filters['department_id']);
            });
        }

        $payrolls = $query->latest('pay_date')->get();

        return view('exports.payroll', [
            'payrolls' => $payrolls,
            'exportedAt' => now()
        ]);
    }
}
