@extends('layouts.app')

@section('title', $applicant->name . ' - Applicant Profile')
@section('page-title', $applicant->name)

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('recruitment.applicants.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Applicants
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Applicant Details -->
            <x-card>
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $applicant->name }}</h3>
                        <p class="text-gray-500">{{ $applicant->jobPosting?->title ?? 'N/A' }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'new' => 'bg-green-100 text-green-700',
                            'screening' => 'bg-yellow-100 text-yellow-700',
                            'interview' => 'bg-purple-100 text-purple-700',
                            'offer' => 'bg-blue-100 text-blue-700',
                            'hired' => 'bg-indigo-100 text-indigo-700',
                            'rejected' => 'bg-red-100 text-red-700',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-sm rounded-full {{ $statusColors[$applicant->status] ?? 'bg-gray-100' }}">
                        {{ ucfirst($applicant->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-500">Email</label>
                        <p class="text-gray-900">{{ $applicant->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Phone</label>
                        <p class="text-gray-900">{{ $applicant->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Applied Date</label>
                        <p class="text-gray-900">{{ $applicant->applied_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Location</label>
                        <p class="text-gray-900">{{ $applicant->location ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($applicant->cover_letter)
                    <div class="mt-4">
                        <label class="text-sm text-gray-500">Cover Letter</label>
                        <p class="text-gray-900 mt-1">{{ $applicant->cover_letter }}</p>
                    </div>
                @endif
            </x-card>

            <!-- Resume -->
            @if($applicant->resume_path)
                <x-card>
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-900">Resume</h4>
                            <p class="text-sm text-gray-500">{{ $applicant->resume_original_name }}</p>
                        </div>
                        <a href="{{ route('recruitment.applicants.download-resume', $applicant) }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Download Resume
                        </a>
                    </div>
                </x-card>
            @endif

            <!-- Notes -->
            @if($applicant->notes)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-2">Notes</h4>
                    <p class="text-gray-700">{{ $applicant->notes }}</p>
                </x-card>
            @endif

            <!-- Interviews -->
            @if($applicant->interviews->count() > 0)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-4">Interviews</h4>
                    <div class="space-y-3">
                        @foreach($applicant->interviews as $interview)
                            <div class="border rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($interview->scheduled_date)->format('M d, Y - h:i A') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ ucfirst($interview->type) }} Interview
                                            @if($interview->location) • {{ $interview->location }} @endif
                                        </p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $interview->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ ucfirst($interview->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Actions -->
            <x-card>
                <h4 class="font-semibold text-gray-900 mb-4">Actions</h4>
                <form action="{{ route('recruitment.applicants.update-status', $applicant) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Update Status</label>
                        <select name="status" class="w-full rounded-lg border-gray-300">
                            <option value="new" {{ $applicant->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="screening" {{ $applicant->status === 'screening' ? 'selected' : '' }}>Screening</option>
                            <option value="interview" {{ $applicant->status === 'interview' ? 'selected' : '' }}>Interview</option>
                            <option value="offer" {{ $applicant->status === 'offer' ? 'selected' : '' }}>Offer</option>
                            <option value="hired" {{ $applicant->status === 'hired' ? 'selected' : '' }}>Hired</option>
                            <option value="rejected" {{ $applicant->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" rows="3" class="w-full rounded-lg border-gray-300">{{ $applicant->notes }}</textarea>
                    </div>
                    <x-button type="submit" class="w-full">Update Status</x-button>
                </form>

                @if($applicant->status !== 'interview')
                    <hr class="my-4">
                    <button type="button" onclick="document.getElementById('schedule-interview-modal').classList.remove('hidden')"
                            class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Schedule Interview
                    </button>
                @endif
            </x-card>

            <!-- Reviewed By -->
            @if($applicant->reviewedBy)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-2">Last Reviewed By</h4>
                    <p class="text-gray-700">{{ $applicant->reviewedBy->name }}</p>
                    @if($applicant->status_changed_at)
                        <p class="text-sm text-gray-500 mt-1">{{ $applicant->status_changed_at->diffForHumans() }}</p>
                    @endif
                </x-card>
            @endif
        </div>
    </div>
</div>

<!-- Schedule Interview Modal -->
<div id="schedule-interview-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Schedule Interview</h3>
        <form action="{{ route('recruitment.applicants.schedule-interview', $applicant) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Scheduled Date</label>
                <input type="datetime-local" name="scheduled_date" class="w-full rounded-lg border-gray-300" required min="{{ now()->addHour()->format('Y-m-d\TH:i') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                <select name="duration_minutes" class="w-full rounded-lg border-gray-300">
                    <option value="30">30 minutes</option>
                    <option value="45">45 minutes</option>
                    <option value="60" selected>1 hour</option>
                    <option value="90">1.5 hours</option>
                    <option value="120">2 hours</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Interview Type</label>
                <select name="type" class="w-full rounded-lg border-gray-300" required>
                    <option value="phone">Phone</option>
                    <option value="video">Video Call</option>
                    <option value="in_person">In Person</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location/Link</label>
                <input type="text" name="location" class="w-full rounded-lg border-gray-300" placeholder="Phone number, Zoom link, or address">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Interviewers</label>
                <select name="interviewers[]" class="w-full rounded-lg border-gray-300" multiple required>
                    @foreach(\App\Models\User::whereIn('role', ['admin', 'hr_manager', 'manager'])->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Questions (optional)</label>
                <textarea name="questions" rows="3" class="w-full rounded-lg border-gray-300" placeholder="Interview questions or notes"></textarea>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="button" onclick="document.getElementById('schedule-interview-modal').classList.add('hidden')"
                        class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit" class="flex-1">Schedule</x-button>
            </div>
        </form>
    </div>
</div>
@endsection
