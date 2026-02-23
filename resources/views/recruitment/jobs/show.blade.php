@extends('layouts.app')

@section('title', $job->title . ' - Job Posting')
@section('page-title', $job->title)

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('recruitment.jobs.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Job Postings
        </a>
        <div class="flex gap-3">
            @can('update', $job)
                <a href="{{ route('recruitment.jobs.edit', $job) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Edit Job
                </a>
            @endcan
            @can('view', App\Models\Applicant::class)
                <a href="{{ route('recruitment.applicants.index', ['job_posting_id' => $job->id]) }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                    View Applicants ({{ $job->applicants->count() }})
                </a>
            @endcan
        </div>
    </div>

    <!-- Job Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">{{ $job->title }}</h3>
                        <p class="text-gray-500">{{ $job->department?->name ?? 'N/A' }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'draft' => 'bg-gray-100 text-gray-700',
                            'published' => 'bg-green-100 text-green-700',
                            'closed' => 'bg-red-100 text-red-700',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-sm rounded-full {{ $statusColors[$job->status] ?? 'bg-gray-100' }}">
                        {{ ucfirst($job->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="text-sm text-gray-500">Location</label>
                        <p class="text-gray-900">{{ $job->location }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Type</label>
                        <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $job->type)) }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Posted Date</label>
                        <p class="text-gray-900">{{ $job->posted_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Closing Date</label>
                        <p class="text-gray-900">{{ $job->closing_date?->format('M d, Y') ?? 'Open' }}</p>
                    </div>
                    @if($job->salary_range)
                        <div class="col-span-2">
                            <label class="text-sm text-gray-500">Salary Range</label>
                            <p class="text-gray-900">{{ $job->salary_range }}</p>
                        </div>
                    @endif
                    @if($job->positions && $job->positions > 1)
                        <div>
                            <label class="text-sm text-gray-500">Positions</label>
                            <p class="text-gray-900">{{ $job->positions }}</p>
                        </div>
                    @endif
                </div>

                <div class="border-t pt-4">
                    <h4 class="font-semibold text-gray-900 mb-2">Description</h4>
                    <div class="text-gray-700 whitespace-pre-line">{{ $job->description }}</div>
                </div>

                @if($job->requirements)
                    <div class="border-t pt-4 mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Requirements</h4>
                        <div class="text-gray-700 whitespace-pre-line">{{ $job->requirements }}</div>
                    </div>
                @endif

                @if($job->responsibilities)
                    <div class="border-t pt-4 mt-4">
                        <h4 class="font-semibold text-gray-900 mb-2">Responsibilities</h4>
                        <div class="text-gray-700 whitespace-pre-line">{{ $job->responsibilities }}</div>
                    </div>
                @endif>

                <div class="border-t pt-4 mt-4 text-sm text-gray-500">
                    Posted by {{ $job->createdBy?->name ?? 'System' }} on {{ $job->created_at->format('M d, Y') }}
                </div>
            </x-card>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statistics -->
            <x-card>
                <h4 class="font-semibold text-gray-900 mb-4">Applicant Statistics</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Applicants</span>
                        <span class="font-semibold">{{ $job->applicants->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">New</span>
                        <span class="font-semibold">{{ $job->applicants->where('status', 'new')->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Interviewing</span>
                        <span class="font-semibold">{{ $job->applicants->where('status', 'interview')->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Hired</span>
                        <span class="font-semibold">{{ $job->applicants->where('status', 'hired')->count() }}</span>
                    </div>
                </div>
            </x-card>

            @can('delete', $job)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-2 text-red-600">Danger Zone</h4>
                    <p class="text-sm text-gray-500 mb-4">Once deleted, this job posting and all associated data will be permanently removed.</p>
                    <form action="{{ route('recruitment.jobs.destroy', $job) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this job posting? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" class="w-full">Delete Job Posting</x-button>
                    </form>
                </x-card>
            @endcan
        </div>
    </div>
</div>
@endsection
