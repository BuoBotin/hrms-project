<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Exports\PayrollExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PayrollController extends Controller
{
    /**
     * Display payroll listing.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $query = Payroll::with(['employee.user']);

        // Filter by month/year
        if ($request->filled('month') && $request->filled('year')) {
            $query->where('month', $request->month)->where('year', $request->year);
        } else {
            $query->where('month', now()->month)->where('year', now()->year);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $payrolls = $query->latest('pay_date')->paginate(15)->withQueryString();
        $employees = Employee::active()->with('user')->get();
        $departments = \App\Models\Department::active()->get();

        // Summary
        $summary = [
            'total_payroll'   => (clone $query)->sum('net_pay'),
            'total_employees' => (clone $query)->distinct('employee_id')->count(),
            'paid'            => (clone $query)->where('status', 'paid')->count(),
            'pending'         => (clone $query)->where('status', 'draft')->count(),
        ];

        return view('payroll.index', compact('payrolls', 'employees', 'departments', 'summary'));
    }

    /**
     * Display employee's payslips.
     */
    public function myPayslips(Request $request)
    {
        $user = $request->user();
        
        // If user is admin, HR, or manager, redirect to general payroll
        if ($user->role !== 'employee') {
            return redirect()->route('payroll.index')
                ->with('info', 'Viewing all payroll records. Use the Payroll menu for management.');
        }
        
        // Explicitly query for employee record
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->route('dashboard')
                ->with('error', 'Employee profile not found. Please contact HR.');
        }

        $payrolls = Payroll::where('employee_id', $employee->id)
            ->where('status', 'paid')
            ->orderBy('pay_date', 'desc')
            ->paginate(10);

        return view('payroll.my-payslips', compact('payrolls', 'employee'));
    }

    /**
     * Display payslip details.
     */
    public function show(Payroll $payroll)
    {
        $this->authorize('view', $payroll);

        $payroll->load(['employee.user', 'processedBy']);

        return view('payroll.show', compact('payroll'));
    }

    /**
     * Show form to create payroll.
     */
    public function create()
    {
        $this->authorize('create', Payroll::class);

        $employees = Employee::active()->with('user')->get();

        return view('payroll.create', compact('employees'));
    }

    /**
     * Store a new payroll record.
     */
    public function store(Request $request)
{
    $this->authorize('create', Payroll::class);

    try {
        $validated = Validator::make($request->all(), [
            'employee_id' => ['required', 'exists:employees,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2000', 'max:' . (now()->year + 1)],
            'pay_period_start' => ['required', 'date'],
            'pay_period_end' => ['required', 'date', 'after_or_equal:pay_period_start'],
            'pay_date' => ['required', 'date', 'after_or_equal:pay_period_end'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'overtime_pay' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ])->validate(); // <-- This runs validation and returns the data array

        $basicSalary = (float) $validated['basic_salary'];
        $allowances = (float) ($validated['allowances'] ?? 0);
        $overtimePay = (float) ($validated['overtime_pay'] ?? 0);
        $bonus = (float) ($validated['bonus'] ?? 0);
        $deductions = (float) ($validated['deductions'] ?? 0);
        $tax = (float) ($validated['tax'] ?? 0);

        $grossPay = $basicSalary + $allowances + $overtimePay + $bonus;
        $netPay = $grossPay - $deductions - $tax;

        Payroll::create([
            'employee_id' => $validated['employee_id'],
            'month' => $validated['month'],
            'year' => $validated['year'],
            'pay_period_start' => $validated['pay_period_start'],
            'pay_period_end' => $validated['pay_period_end'],
            'pay_date' => $validated['pay_date'],
            'basic_salary' => $basicSalary,
            'allowances' => $allowances,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'deductions' => $deductions,
            'tax' => $tax,
            'gross_pay' => $grossPay,
            'net_pay' => $netPay,
            'status' => 'draft',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll record created successfully.');

    } catch (ValidationException $e) {
        return redirect()->back()
            ->withErrors($e->errors())
            ->withInput();
    }
}

    /**
     * Process payroll.
     */
    public function process(Request $request, Payroll $payroll)
    {
        $this->authorize('process', $payroll);

        if ($payroll->status === 'paid') {
            return back()->with('error', 'Payroll already paid.');
        }

        $payroll->update([
            'status' => 'processed',
            'processed_by' => $request->user()->id,
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Payroll processed successfully.');
    }

    /**
     * Mark payroll as paid.
     */
    public function markAsPaid(Payroll $payroll)
    {
        $this->authorize('process', $payroll);

        if ($payroll->status === 'draft') {
            return back()->with('error', 'Please process payroll before marking as paid.');
        }

        $payroll->update(['status' => 'paid']);

        // Send notification to employee
        $payroll->employee->user->notify(new \App\Notifications\PayrollGenerated($payroll));

        return back()->with('success', 'Payroll marked as paid.');
    }

    /**
     * Update payroll.
     */
    public function update(Request $request, Payroll $payroll)
    {
        $this->authorize('update', $payroll);

        $validated = $request->validate([
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'overtime_pay' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $basicSalary = (float) $validated['basic_salary'];
        $allowances = (float) ($validated['allowances'] ?? 0);
        $overtimePay = (float) ($validated['overtime_pay'] ?? 0);
        $bonus = (float) ($validated['bonus'] ?? 0);
        $deductions = (float) ($validated['deductions'] ?? 0);
        $tax = (float) ($validated['tax'] ?? 0);

        $grossPay = $basicSalary + $allowances + $overtimePay + $bonus;
        $netPay = $grossPay - $deductions - $tax;

        $payroll->update([
            'basic_salary' => $basicSalary,
            'allowances' => $allowances,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'deductions' => $deductions,
            'tax' => $tax,
            'net_pay' => $netPay,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Payroll updated successfully.');
    }

    /**
     * Delete payroll.
     */
    public function destroy(Payroll $payroll)
    {
        $this->authorize('delete', $payroll);

        if ($payroll->status === 'paid') {
            return back()->with('error', 'Cannot delete paid payroll.');
        }

        $payroll->delete();

        return back()->with('success', 'Payroll deleted successfully.');
    }

    /**
     * Generate payslip PDF (placeholder).
     */
    public function downloadPayslip(Payroll $payroll)
    {
        $this->authorize('downloadPayslip', $payroll);

        // In a real application, this would generate a PDF
        return view('payroll.payslip-pdf', compact('payroll'));
    }

    /**
     * Export payroll to Excel.
     */
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $filters = $request->only(['month', 'year', 'employee_id', 'status', 'department_id']);

        return Excel::download(new PayrollExport($filters), 
            'payroll-' . now()->format('Y-m') . '.xlsx');
    }

    /**
     * Export payroll to CSV.
     */
    public function exportCsv(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $filters = $request->only(['month', 'year', 'employee_id', 'status', 'department_id']);

        return Excel::download(new PayrollExport($filters), 
            'payroll-' . now()->format('Y-m') . '.csv', 
            \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Export payroll to PDF.
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $query = Payroll::with(['employee.user']);

        // Apply filters
        if ($request->filled('month') && $request->filled('year')) {
            $query->where('month', $request->month)->where('year', $request->year);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payrolls = $query->latest('pay_date')->get();

        $pdf = Pdf::loadView('exports.payroll-pdf', [
            'payrolls' => $payrolls,
            'exportedAt' => now()
        ]);

        return $pdf->download('payroll-' . now()->format('Y-m') . '.pdf');
    }
}
