<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobPostingController extends Controller
{
    /**
     * Display a listing of job postings.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', JobPosting::class);

        $query = JobPosting::with(['department', 'createdBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $jobPostings = $query->latest('posted_date')->paginate(20);
        $departments = Department::active()->get();

        return view('recruitment.jobs.index', compact('jobPostings', 'departments'));
    }

    /**
     * Show the form for creating a new job posting.
     */
    public function create()
    {
        $this->authorize('create', JobPosting::class);

        $departments = Department::active()->get();
        return view('recruitment.jobs.create', compact('departments'));
    }

    /**
     * Store a newly created job posting.
     */
    public function store(Request $request)
    {
        $this->authorize('create', JobPosting::class);

        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:full_time,part_time,contract,internship'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'positions' => ['nullable', 'integer', 'min:1'],
            'posted_date' => ['required', 'date'],
            'closing_date' => ['nullable', 'date', 'after:posted_date'],
            'status' => ['required', 'in:draft,published,closed'],
        ]);

        JobPosting::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('jobs.index')
            ->with('success', 'Job posting created successfully.');
    }

    /**
     * Display the specified job posting.
     */
    public function show(JobPosting $job)
    {
        $this->authorize('view', $job);

        $job->load(['department', 'applicants', 'createdBy']);
        
        return view('recruitment.jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified job posting.
     */
    public function edit(JobPosting $job)
    {
        $this->authorize('update', $job);

        $departments = Department::active()->get();
        return view('recruitment.jobs.edit', compact('job', 'departments'));
    }

    /**
     * Update the specified job posting.
     */
    public function update(Request $request, JobPosting $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:full_time,part_time,contract,internship'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'positions' => ['nullable', 'integer', 'min:1'],
            'posted_date' => ['required', 'date'],
            'closing_date' => ['nullable', 'date', 'after:posted_date'],
            'status' => ['required', 'in:draft,published,closed'],
        ]);

        $job->update($validated);

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job posting updated successfully.');
    }

    /**
     * Remove the specified job posting.
     */
    public function destroy(JobPosting $job)
    {
        $this->authorize('delete', $job);

        if ($job->applicants()->count() > 0) {
            return back()->with('error', 'Cannot delete job posting with applicants.');
        }

        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Job posting deleted successfully.');
    }
}
