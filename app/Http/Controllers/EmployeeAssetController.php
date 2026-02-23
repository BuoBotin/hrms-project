<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAsset;
use Illuminate\Http\Request;

class EmployeeAssetController extends Controller
{
    public function index(Employee $employee)
    {
        $this->authorize('viewAny', [EmployeeAsset::class, $employee]);
        
        $assets = $employee->assets()->latest()->get();
        return view('employees.assets.index', compact('employee', 'assets'));
    }

    public function create(Employee $employee)
    {
        $this->authorize('create', [EmployeeAsset::class, $employee]);
        return view('employees.assets.create', compact('employee'));
    }

    public function store(Request $request, Employee $employee)
    {
        $this->authorize('create', [EmployeeAsset::class, $employee]);

        $validated = $request->validate([
            'asset_name' => ['required', 'string', 'max:255'],
            'asset_tag' => ['required', 'string', 'max:100', 'unique:employee_assets,asset_tag'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'assigned_date' => ['required', 'date'],
            'expected_return_date' => ['nullable', 'date'],
            'condition_notes' => ['nullable', 'string'],
            'value' => ['nullable', 'numeric', 'min:0'],
        ]);

        EmployeeAsset::create([
            'employee_id' => $employee->id,
            'asset_name' => $validated['asset_name'],
            'asset_tag' => $validated['asset_tag'],
            'serial_number' => $validated['serial_number'] ?? null,
            'category' => $validated['category'] ?? null,
            'brand' => $validated['brand'] ?? null,
            'model' => $validated['model'] ?? null,
            'assigned_date' => $validated['assigned_date'],
            'expected_return_date' => $validated['expected_return_date'] ?? null,
            'condition_notes' => $validated['condition_notes'] ?? null,
            'value' => $validated['value'] ?? null,
            'assigned_by' => $request->user()->id,
        ]);

        return redirect()->route('employees.assets.index', $employee)
            ->with('success', 'Asset assigned successfully.');
    }

    public function returnAsset(Employee $employee, EmployeeAsset $asset)
    {
        $this->authorize('update', [$asset, $employee]);

        $asset->returnAsset();

        return redirect()->route('employees.assets.index', $employee)
            ->with('success', 'Asset returned successfully.');
    }

    public function destroy(Employee $employee, EmployeeAsset $asset)
    {
        $this->authorize('delete', [$asset, $employee]);
        $asset->delete();

        return redirect()->route('employees.assets.index', $employee)
            ->with('success', 'Asset record deleted successfully.');
    }
}
