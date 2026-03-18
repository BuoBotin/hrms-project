<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Exports\EmployeesExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        $query = Employee::with(['user', 'department', 'manager']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->orWhere('employee_id', 'like', "%{$search}%")
            ->orWhere('position', 'like', "%{$search}%");
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by employment type
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $employees = $query->paginate(15)->withQueryString();
        $departments = Department::active()->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        $this->authorize('create', Employee::class);

        $departments = Department::active()->get();
        $managers = User::where('role', 'manager')
            ->orWhere('role', 'hr_manager')
            ->orWhere('role', 'admin')
            ->get();

        return view('employees.create', compact('departments', 'managers'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Employee::class);
        try {

            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'phone' => ['nullable', 'string', 'max:20'],
                'address' => ['nullable', 'string'],
                'date_of_birth' => ['nullable', 'date', 'before:today'],
                'department_id' => ['nullable', 'exists:departments,id'],
                'position' => ['nullable', 'string', 'max:255'],
                'hire_date' => ['nullable', 'date', 'before_or_equal:today'],
                'employment_type' => ['nullable', 'in:full_time,part_time,contract,internship'],
                'salary' => ['nullable', 'numeric', 'min:0'],
                'manager_id' => ['nullable', 'exists:users,id'],
                'office_location' => ['nullable', 'string', 'max:255'],
                'emergency_contact_name' => ['nullable', 'string', 'max:255'],
                'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
                'emergency_contact_relationship' => ['nullable', 'string', 'max:100'],
            ]);
    
            $validator->validate();
    
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'employee',
                'phone' => $request->phone,
                'address' => $request->address,
                'date_of_birth' => $request->date_of_birth,
            ]);
    
            // Create employee record
            Employee::create([
                'user_id' => $user->id,
                'department_id' => $request->department_id,
                'position' => $request->position,
                'hire_date' => $request->hire_date,
                'employment_type' => $request->employment_type ?? 'full_time',
                'salary' => $request->salary,
                'manager_id' => $request->manager_id,
                'office_location' => $request->office_location,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_relationship' => $request->emergency_contact_relationship,
            ]);
    
            $employee = Employee::where('user_id', $user->id)->first();
    
            // Send notification to HR and Admin about new employee
            $hrAndAdmins = User::whereIn('role', ['admin', 'hr_manager'])->get();
            foreach ($hrAndAdmins as $hrUser) {
                $hrUser->notify(new \App\Notifications\NewEmployeeJoined($employee));
            }
    
            return redirect()->route('employees.index')
                ->with('success', 'Employee created successfully.');
        }  catch (ValidationException $e) {
            return redirect()->back()
                    ->withErrors($e->errors()) 
                    ->withInput();
        }
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee)
    {
        $this->authorize('view', $employee);

        $employee->load([
            'user',
            'department',
            'manager',
            'subordinates',
            'documents',
            'assets',
            'emergencyContacts',
            'salaryHistories'
        ]);

        // Get leave balance
        $leaveBalance = [];
        $leaveTypes = \App\Models\LeaveType::active()->get();
        foreach ($leaveTypes as $leaveType) {
            $usedDays = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveType->id)
                ->where('status', 'approved')
                ->whereYear('start_date', now()->year)
                ->sum('total_days');

            $leaveBalance[] = [
                'leave_type' => $leaveType,
                'total' => $leaveType->days_per_year,
                'used' => $usedDays,
                'remaining' => max(0, $leaveType->days_per_year - $usedDays),
            ];
        }

        // Get recent attendance
        $recentAttendance = \App\Models\Attendance::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // Get recent leave requests
        $recentLeaves = \App\Models\LeaveRequest::where('employee_id', $employee->id)
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('employees.show', compact('employee', 'leaveBalance', 'recentAttendance', 'recentLeaves'));
    }

    /**
     * Show the employee profile (for current user).
     */
    public function profile(Request $request)
    {
        $employee = $request->user()->employee;

        if (!$employee) {
            return redirect()->route('profile.edit')
                ->with('error', 'Employee profile not found. Please contact HR.');
        }

        return redirect()->route('employees.show', $employee);
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee)
    {
        $this->authorize('update', $employee);

        $departments = Department::active()->get();
        $managers = User::where('role', 'manager')
            ->orWhere('role', 'hr_manager')
            ->orWhere('role', 'admin')
            ->get();

        return view('employees.edit', compact('employee', 'departments', 'managers'));
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $employee->user_id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:255'],
            'hire_date' => ['nullable', 'date', 'before_or_equal:today'],
            'employment_type' => ['nullable', 'in:full_time,part_time,contract,internship'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'office_location' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:active,on_leave,terminated,resigned'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:100'],
        ]);

        $validator->validate();

        // Update user
        $employee->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
        ]);

        // Update employee
        $employee->update([
            'department_id' => $request->department_id,
            'position' => $request->position,
            'hire_date' => $request->hire_date,
            'employment_type' => $request->employment_type,
            'salary' => $request->salary,
            'manager_id' => $request->manager_id,
            'office_location' => $request->office_location,
            'status' => $request->status ?? $employee->status,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'emergency_contact_relationship' => $request->emergency_contact_relationship,
        ]);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee.
     */
    public function destroy(Employee $employee)
    {
        $this->authorize('delete', $employee);

        $employee->user->delete(); // Cascade will delete employee

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Export employees to Excel.
     */
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        $filters = $request->only(['search', 'department', 'status', 'employment_type']);

        return Excel::download(new EmployeesExport($filters), 
            'employees-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export employees to CSV.
     */
    public function exportCsv(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        $filters = $request->only(['search', 'department', 'status', 'employment_type']);

        return Excel::download(new EmployeesExport($filters), 
            'employees-' . now()->format('Y-m-d') . '.csv', 
            \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Export employees to PDF.
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', Employee::class);

        $query = Employee::with(['user', 'department']);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->get();

        $pdf = Pdf::loadView('exports.employees-pdf', [
            'employees' => $employees,
            'exportedAt' => now()
        ]);

        return $pdf->download('employees-' . now()->format('Y-m-d') . '.pdf');
    }
}
