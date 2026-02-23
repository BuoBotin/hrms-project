<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Holiday;
use App\Models\LeaveType;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Check if user has admin or HR manager role.
     */
    protected function isAdminOrHR(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'hr_manager']);
    }

    /**
     * Check if user is admin.
     */
    protected function isAdmin(): bool
    {
        return auth()->user()->role === 'admin';
    }

    /**
     * Display company settings.
     */
    public function company()
    {
        if (!$this->isAdminOrHR()) {
            abort(403, 'Unauthorized access. Only Admin and HR Manager can access settings.');
        }

        $settings = [
            'company_name' => Setting::get('company_name', config('app.name')),
            'company_address' => Setting::get('company_address', ''),
            'company_phone' => Setting::get('company_phone', ''),
            'company_email' => Setting::get('company_email', ''),
            'company_website' => Setting::get('company_website', ''),
            'company_logo' => Setting::get('company_logo', ''),
            'tax_id' => Setting::get('tax_id', ''),
            'currency' => Setting::get('currency', 'USD'),
            'timezone' => Setting::get('timezone', config('app.timezone')),
            'date_format' => Setting::get('date_format', 'Y-m-d'),
        ];

        return view('settings.company', compact('settings'));
    }

    /**
     * Update company settings.
     */
    public function updateCompany(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can update settings.');
        }

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_address' => ['nullable', 'string'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_logo' => ['nullable', 'image', 'max:2048'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'currency' => ['required', 'string', 'max:3'],
            'timezone' => ['required', 'string', 'max:100'],
            'date_format' => ['required', 'string', 'max:20'],
        ]);

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            $logoPath = $request->file('company_logo')->store('company', 'public');
            
            // Delete old logo
            $oldLogo = Setting::get('company_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            
            Setting::set('company_logo', $logoPath, ['group' => 'company']);
        }

        foreach ($validated as $key => $value) {
            if ($key !== 'company_logo') {
                Setting::set($key, $value, ['group' => 'company']);
            }
        }

        return back()->with('success', 'Company settings updated successfully.');
    }

    /**
     * Display leave types settings.
     */
    public function leaveTypes()
    {
        if (!$this->isAdminOrHR()) {
            abort(403, 'Unauthorized access. Only Admin and HR Manager can access settings.');
        }

        $leaveTypes = LeaveType::withCount('leaveRequests')->get();

        return view('settings.leave-types', compact('leaveTypes'));
    }

    /**
     * Store leave type.
     */
    public function storeLeaveType(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:leave_types,code'],
            'description' => ['nullable', 'string'],
            'days_per_year' => ['required', 'integer', 'min:0'],
            'is_paid' => ['boolean'],
            'requires_approval' => ['boolean'],
            'carry_over_allowed' => ['boolean'],
            'max_carry_over_days' => ['nullable', 'integer', 'min:0'],
            'minimum_service_months' => ['nullable', 'integer', 'min:0'],
        ]);

        LeaveType::create($validated + [
            'is_paid' => $request->has('is_paid'),
            'requires_approval' => $request->has('requires_approval'),
            'carry_over_allowed' => $request->has('carry_over_allowed'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Leave type created successfully.');
    }

    /**
     * Update leave type.
     */
    public function updateLeaveType(Request $request, LeaveType $leaveType)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:leave_types,code,' . $leaveType->id],
            'description' => ['nullable', 'string'],
            'days_per_year' => ['required', 'integer', 'min:0'],
            'is_paid' => ['boolean'],
            'requires_approval' => ['boolean'],
            'carry_over_allowed' => ['boolean'],
            'max_carry_over_days' => ['nullable', 'integer', 'min:0'],
            'minimum_service_months' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $leaveType->update($validated + [
            'is_paid' => $request->has('is_paid'),
            'requires_approval' => $request->has('requires_approval'),
            'carry_over_allowed' => $request->has('carry_over_allowed'),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Leave type updated successfully.');
    }

    /**
     * Delete leave type.
     */
    public function destroyLeaveType(LeaveType $leaveType)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        if ($leaveType->leaveRequests_count > 0) {
            return back()->with('error', 'Cannot delete leave type with existing requests.');
        }

        $leaveType->delete();

        return back()->with('success', 'Leave type deleted successfully.');
    }

    /**
     * Display holidays settings.
     */
    public function holidays()
    {
        if (!$this->isAdminOrHR()) {
            abort(403, 'Unauthorized access. Only Admin and HR Manager can access settings.');
        }

        $holidays = Holiday::orderBy('date')->get();

        return view('settings.holidays', compact('holidays'));
    }

    /**
     * Store holiday.
     */
    public function storeHoliday(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:public,company,optional'],
            'description' => ['nullable', 'string'],
            'is_recurring' => ['boolean'],
        ]);

        Holiday::create($validated + [
            'is_recurring' => $request->has('is_recurring'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Holiday created successfully.');
    }

    /**
     * Update holiday.
     */
    public function updateHoliday(Request $request, Holiday $holiday)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'type' => ['required', 'in:public,company,optional'],
            'description' => ['nullable', 'string'],
            'is_recurring' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $holiday->update($validated + [
            'is_recurring' => $request->has('is_recurring'),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Holiday updated successfully.');
    }

    /**
     * Delete holiday.
     */
    public function destroyHoliday(Holiday $holiday)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $holiday->delete();

        return back()->with('success', 'Holiday deleted successfully.');
    }

    /**
     * Display departments settings.
     */
    public function departments()
    {
        if (!$this->isAdminOrHR()) {
            abort(403, 'Unauthorized access. Only Admin and HR Manager can access settings.');
        }

        $departments = Department::with('manager')->get();
        $managers = User::whereIn('role', ['admin', 'hr_manager', 'manager'])->get();

        return view('settings.departments', compact('departments', 'managers'));
    }

    /**
     * Store department.
     */
    public function storeDepartment(Request $request)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'string', 'max:50'],
        ]);

        Department::create($validated + ['is_active' => true]);

        return back()->with('success', 'Department created successfully.');
    }

    /**
     * Update department.
     */
    public function updateDepartment(Request $request, Department $department)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code,' . $department->id],
            'description' => ['nullable', 'string'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);

        $department->update($validated + [
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Department updated successfully.');
    }

    /**
     * Delete department.
     */
    public function destroyDepartment(Department $department)
    {
        if (!$this->isAdmin()) {
            abort(403, 'Unauthorized access. Only Admin can manage settings.');
        }

        if ($department->employees_count > 0) {
            return back()->with('error', 'Cannot delete department with employees.');
        }

        $department->delete();

        return back()->with('success', 'Department deleted successfully.');
    }
}
