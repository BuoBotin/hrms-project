<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobPosting;
use App\Models\Interview;
use App\Notifications\ApplicantStatusChanged;
use App\Notifications\InterviewScheduled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicantController extends Controller
{
    /**
     * Display a listing of applicants.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Applicant::class);

        $query = Applicant::with(['jobPosting', 'reviewedBy']);

        if ($request->filled('job_posting_id')) {
            $query->where('job_posting_id', $request->job_posting_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $applicants = $query->latest('applied_date')->paginate(20);
        $jobs = JobPosting::published()->get();

        return view('recruitment.applicants.index', compact('applicants', 'jobs'));
    }

    /**
     * Display the specified applicant.
     */
    public function show(Applicant $applicant)
    {
        $this->authorize('view', $applicant);

        $applicant->load(['jobPosting', 'interviews', 'reviewedBy']);
        
        return view('recruitment.applicants.show', compact('applicant'));
    }

    /**
     * Update applicant status.
     */
    public function updateStatus(Request $request, Applicant $applicant)
    {
        $this->authorize('update', $applicant);

        $validated = $request->validate([
            'status' => ['required', 'in:new,screening,interview,offer,hired,rejected'],
            'notes' => ['nullable', 'string'],
        ]);

        $applicant->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $applicant->notes,
            'reviewed_by' => $request->user()->id,
            'status_changed_at' => now(),
        ]);

        // Send notification
        $applicant->notify(new ApplicantStatusChanged($applicant));

        return back()->with('success', 'Applicant status updated successfully.');
    }

    /**
     * Schedule interview for applicant.
     */
    public function scheduleInterview(Request $request, Applicant $applicant)
    {
        $this->authorize('update', $applicant);

        $validated = $request->validate([
            'scheduled_date' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:180'],
            'location' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:phone,video,in_person'],
            'interviewers' => ['required', 'array', 'min:1'],
            'questions' => ['nullable', 'string'],
        ]);

        $interview = Interview::create([
            'applicant_id' => $applicant->id,
            'job_posting_id' => $applicant->job_posting_id,
            'scheduled_date' => $validated['scheduled_date'],
            'duration_minutes' => $validated['duration_minutes'] ?? 60,
            'location' => $validated['location'],
            'type' => $validated['type'],
            'interviewers' => $validated['interviewers'],
            'questions' => $validated['questions'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        // Update applicant status
        $applicant->update(['status' => 'interview']);

        // Send notification
        $applicant->notify(new InterviewScheduled($interview));

        return back()->with('success', 'Interview scheduled successfully.');
    }

    /**
     * Download applicant resume.
     */
    public function downloadResume(Applicant $applicant)
    {
        $this->authorize('view', $applicant);

        if (!$applicant->resume_path) {
            return back()->with('error', 'Resume not found.');
        }

        return Storage::disk('public')->download($applicant->resume_path, $applicant->resume_original_name);
    }

    /**
     * Delete applicant.
     */
    public function destroy(Applicant $applicant)
    {
        $this->authorize('delete', $applicant);

        // Delete resume file
        if ($applicant->resume_path) {
            Storage::disk('public')->delete($applicant->resume_path);
        }

        $applicant->delete();

        return redirect()->route('applicants.index')
            ->with('success', 'Applicant deleted successfully.');
    }
}
