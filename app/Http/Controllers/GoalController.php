<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Employee;
use App\Notifications\GoalDueSoon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoalController extends Controller
{
    /**
     * Display a listing of goals.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'employee') {
            // Employees see only their own goals
            $employee = $user->employee;
            if (!$employee) {
                return redirect()->route('dashboard')->with('error', 'Employee profile not found.');
            }
            $goals = $employee->goals()->latest()->get();
        } else {
            // Managers/HR see goals of their team or all goals
            if ($request->filled('employee_id')) {
                $goals = Goal::where('employee_id', $request->employee_id)
                    ->with(['employee.user', 'createdBy', 'reviewer'])
                    ->latest()
                    ->get();
            } else {
                $goals = Goal::with(['employee.user', 'createdBy', 'reviewer'])
                    ->latest()
                    ->paginate(20);
            }
        }

        $employees = Employee::with('user')->get();

        return view('performance.goals.index', compact('goals', 'employees'));
    }

    /**
     * Show the form for creating a new goal.
     */
    public function create()
    {
        $this->authorize('create', Goal::class);
        
        $employees = Employee::with('user')->get();
        return view('performance.goals.create', compact('employees'));
    }

    /**
     * Store a newly created goal.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Goal::class);

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'goal_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['required', 'date', 'after:today'],
            'status' => ['required', 'in:pending,in_progress,achieved,not_achieved'],
        ]);

        Goal::create([
            'employee_id' => $validated['employee_id'],
            'goal_name' => $validated['goal_name'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
            'status' => $validated['status'],
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('performance.goals.index')
            ->with('success', 'Goal created successfully.');
    }

    /**
     * Display the specified goal.
     */
    public function show(Goal $goal)
    {
        $this->authorize('view', $goal);
        
        $goal->load(['employee.user', 'createdBy', 'reviewer', 'appraisalItems']);
        return view('performance.goals.show', compact('goal'));
    }

    /**
     * Show the form for editing the specified goal.
     */
    public function edit(Goal $goal)
    {
        $this->authorize('update', $goal);
        
        $employees = Employee::with('user')->get();
        return view('performance.goals.edit', compact('goal', 'employees'));
    }

    /**
     * Update the specified goal.
     */
    public function update(Request $request, Goal $goal)
    {
        $this->authorize('update', $goal);

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'goal_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,in_progress,achieved,not_achieved'],
            'review_comments' => ['nullable', 'string'],
        ]);

        $goal->update($validated + [
            'reviewer_id' => $request->user()->id,
            'completed_at' => in_array($validated['status'], ['achieved', 'not_achieved']) ? now() : null,
        ]);

        return redirect()->route('performance.goals.show', $goal)
            ->with('success', 'Goal updated successfully.');
    }

    /**
     * Remove the specified goal.
     */
    public function destroy(Goal $goal)
    {
        $this->authorize('delete', $goal);

        $goal->delete();

        return redirect()->route('performance.goals.index')
            ->with('success', 'Goal deleted successfully.');
    }
}
