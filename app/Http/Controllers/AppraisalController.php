<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\AppraisalItem;
use App\Models\Employee;
use App\Models\Goal;
use App\Notifications\AppraisalSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppraisalController extends Controller
{
    /**
     * Display a listing of appraisals.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'employee') {
            // Employees see only their own appraisals
            $employee = $user->employee;
            if (!$employee) {
                return redirect()->route('dashboard')->with('error', 'Employee profile not found.');
            }
            $appraisals = $employee->appraisals()
                ->with('reviewer')
                ->latest('appraisal_date')
                ->get();
        } else {
            // Managers/HR see appraisals they've done or all appraisals
            $query = Appraisal::with(['employee.user', 'reviewer']);
            
            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }
            
            $appraisals = $query->latest('appraisal_date')->paginate(20);
        }

        $employees = Employee::with('user')->get();

        return view('performance.appraisals.index', compact('appraisals', 'employees'));
    }

    /**
     * Show the form for creating a new appraisal.
     */
    public function create()
    {
        $this->authorize('create', Appraisal::class);
        
        $employees = Employee::with('user')->get();
        $goals = Goal::active()->get();
        
        return view('performance.appraisals.create', compact('employees', 'goals'));
    }

    /**
     * Store a newly created appraisal.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Appraisal::class);

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'review_period_start' => ['required', 'date'],
            'review_period_end' => ['required', 'date', 'after:review_period_start'],
            'type' => ['required', 'in:probation,annual,mid_year,project'],
            'strengths' => ['nullable', 'string'],
            'areas_for_improvement' => ['nullable', 'string'],
            'comments' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.category' => ['required', 'string'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'items.*.weight' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::beginTransaction();
        try {
            // Create appraisal
            $appraisal = Appraisal::create([
                'employee_id' => $validated['employee_id'],
                'reviewer_id' => $request->user()->id,
                'appraisal_date' => now(),
                'review_period_start' => $validated['review_period_start'],
                'review_period_end' => $validated['review_period_end'],
                'type' => $validated['type'],
                'strengths' => $validated['strengths'] ?? null,
                'areas_for_improvement' => $validated['areas_for_improvement'] ?? null,
                'comments' => $validated['comments'] ?? null,
                'status' => 'draft',
            ]);

            // Create appraisal items
            foreach ($validated['items'] as $item) {
                AppraisalItem::create([
                    'appraisal_id' => $appraisal->id,
                    'category' => $item['category'],
                    'description' => $item['description'] ?? null,
                    'rating' => $item['rating'],
                    'weight' => $item['weight'] ?? 1,
                ]);
            }

            // Calculate overall rating
            $overallRating = $appraisal->calculateOverallRating();
            $appraisal->update(['overall_rating' => $overallRating]);

            DB::commit();

            return redirect()->route('performance.appraisals.index')
                ->with('success', 'Appraisal draft created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create appraisal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified appraisal.
     */
    public function show(Appraisal $appraisal)
    {
        $this->authorize('view', $appraisal);
        
        $appraisal->load(['employee.user', 'reviewer', 'items']);
        return view('performance.appraisals.show', compact('appraisal'));
    }

    /**
     * Show the form for editing the specified appraisal.
     */
    public function edit(Appraisal $appraisal)
    {
        $this->authorize('update', $appraisal);
        
        if ($appraisal->status !== 'draft') {
            return redirect()->route('performance.appraisals.show', $appraisal)
                ->with('error', 'Cannot edit submitted appraisals.');
        }
        
        $employees = Employee::with('user')->get();
        $appraisal->load('items');
        
        return view('performance.appraisals.edit', compact('appraisal', 'employees'));
    }

    /**
     * Update the specified appraisal.
     */
    public function update(Request $request, Appraisal $appraisal)
    {
        $this->authorize('update', $appraisal);

        if ($appraisal->status !== 'draft') {
            return back()->with('error', 'Cannot update submitted appraisals.');
        }

        $validated = $request->validate([
            'strengths' => ['nullable', 'string'],
            'areas_for_improvement' => ['nullable', 'string'],
            'comments' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['nullable', 'exists:appraisal_items,id'],
            'items.*.category' => ['required', 'string'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'items.*.weight' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::beginTransaction();
        try {
            // Update appraisal
            $appraisal->update([
                'strengths' => $validated['strengths'] ?? null,
                'areas_for_improvement' => $validated['areas_for_improvement'] ?? null,
                'comments' => $validated['comments'] ?? null,
            ]);

            // Update or create items
            foreach ($validated['items'] as $itemData) {
                if (isset($itemData['id'])) {
                    // Update existing
                    AppraisalItem::where('id', $itemData['id'])->update([
                        'category' => $itemData['category'],
                        'description' => $itemData['description'] ?? null,
                        'rating' => $itemData['rating'],
                        'weight' => $itemData['weight'] ?? 1,
                    ]);
                } else {
                    // Create new
                    AppraisalItem::create([
                        'appraisal_id' => $appraisal->id,
                        'category' => $itemData['category'],
                        'description' => $itemData['description'] ?? null,
                        'rating' => $itemData['rating'],
                        'weight' => $itemData['weight'] ?? 1,
                    ]);
                }
            }

            // Recalculate overall rating
            $overallRating = $appraisal->calculateOverallRating();
            $appraisal->update(['overall_rating' => $overallRating]);

            DB::commit();

            return redirect()->route('performance.appraisals.show', $appraisal)
                ->with('success', 'Appraisal updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update appraisal: ' . $e->getMessage());
        }
    }

    /**
     * Submit the appraisal.
     */
    public function submit(Request $request, Appraisal $appraisal)
    {
        $this->authorize('update', $appraisal);

        if ($appraisal->status !== 'draft') {
            return back()->with('error', 'Only draft appraisals can be submitted.');
        }

        if (!$appraisal->items()->exists()) {
            return back()->with('error', 'Cannot submit appraisal without items.');
        }

        $appraisal->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Notify employee
        $appraisal->employee->user->notify(new AppraisalSubmitted($appraisal));

        return redirect()->route('performance.appraisals.show', $appraisal)
            ->with('success', 'Appraisal submitted successfully.');
    }

    /**
     * Employee acknowledges the appraisal.
     */
    public function acknowledge(Appraisal $appraisal)
    {
        $this->authorize('view', $appraisal);

        $user = auth()->user();
        
        if ($user->id !== $appraisal->employee->user_id) {
            return back()->with('error', 'Only the employee can acknowledge this appraisal.');
        }

        $appraisal->update([
            'status' => 'completed',
            'acknowledged_at' => now(),
        ]);

        return redirect()->route('performance.appraisals.show', $appraisal)
            ->with('success', 'Appraisal acknowledged successfully.');
    }

    /**
     * Remove the specified appraisal.
     */
    public function destroy(Appraisal $appraisal)
    {
        $this->authorize('delete', $appraisal);

        if ($appraisal->status !== 'draft') {
            return back()->with('error', 'Only draft appraisals can be deleted.');
        }

        $appraisal->delete();

        return redirect()->route('performance.appraisals.index')
            ->with('success', 'Appraisal deleted successfully.');
    }
}
