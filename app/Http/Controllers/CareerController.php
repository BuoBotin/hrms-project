<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Applicant;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareerController extends Controller
{
    /**
     * Display public career page with job listings.
     */
    public function index()
    {
        $jobs = JobPosting::published()
            ->with(['department'])
            ->latest('posted_date')
            ->paginate(10);

        return view('careers.index', compact('jobs'));
    }

    /**
     * Display job details.
     */
    public function show(JobPosting $job)
    {
        if (!$job->isAcceptingApplications()) {
            abort(404, 'This position is no longer accepting applications.');
        }

        $job->load('department');

        return view('careers.show', compact('job'));
    }

    /**
     * Show application form.
     */
    public function apply(JobPosting $job)
    {
        if (!$job->isAcceptingApplications()) {
            abort(404, 'This position is no longer accepting applications.');
        }

        $job->load('department');

        return view('careers.apply', compact('job'));
    }

    /**
     * Submit job application.
     */
    public function submit(Request $request, JobPosting $job)
    {
        if (!$job->isAcceptingApplications()) {
            abort(404, 'This position is no longer accepting applications.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5MB
            'cover_letter' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
        ]);

        // Store resume
        $resumePath = $request->file('resume')->store('resumes/' . $job->id, 'public');

        Applicant::create([
            'job_posting_id' => $job->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'resume_path' => $resumePath,
            'resume_original_name' => $request->file('resume')->getClientOriginalName(),
            'cover_letter' => $validated['cover_letter'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'status' => 'new',
            'applied_date' => now(),
        ]);

        return redirect()->route('careers.thank-you', $job)
            ->with('success', 'Your application has been submitted successfully!');
    }

    /**
     * Display thank you page after application.
     */
    public function thankYou(JobPosting $job)
    {
        return view('careers.thank-you', compact('job'));
    }
}
