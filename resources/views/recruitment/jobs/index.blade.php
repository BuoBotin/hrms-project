@extends('layouts.app')

@section('title', 'Job Postings - Recruitment')
@section('page-title', 'Job Postings')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Job Postings</h2>
            <p class="text-sm text-gray-500">Manage job openings and track applicants</p>
        </div>
        <a href="{{ route('recruitment.jobs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + New Job Posting
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card title="Total Jobs" :value="$jobPostings->total()" icon="document" color="blue" />
        <x-stat-card title="Published" :value="$jobPostings->where('status', 'published')->count()" icon="check" color="green" />
        <x-stat-card title="Draft" :value="$jobPostings->where('status', 'draft')->count()" icon="clock" color="yellow" />
        <x-stat-card title="Closed" :value="$jobPostings->where('status', 'closed')->count()" icon="x" color="red" />
    </div>

    <!-- Filters -->
    <x-card>
        <form action="{{ route('recruitment.jobs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="search">Search</x-label>
                <x-input type="text" name="search" id="search" :value="request('search')" placeholder="Job title..." icon="search" />
            </div>
            <div>
                <x-label for="department">Department</x-label>
                <x-select name="department" id="department" :options="$departments->pluck('name', 'id')" :value="request('department')" placeholder="All Departments" />
            </div>
            <div>
                <x-label for="status">Status</x-label>
                <x-select name="status" id="status" :options="['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed']" :value="request('status')" placeholder="All Status" />
            </div>
            <div class="flex items-end">
                <x-button type="submit" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Job Postings Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Posted</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applicants</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($jobPostings as $job)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $job->title }}</div>
                                <div class="text-xs text-gray-500">{{ $job->type_label }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $job->department?->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $job->location }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $job->posted_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-blue-600">{{ $job->applicants->count() }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$job->status_color">
                                    {{ ucfirst($job->status) }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('recruitment.jobs.show', $job) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                <a href="{{ route('recruitment.jobs.edit', $job) }}" class="text-gray-600 hover:text-gray-900 ml-3">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No job postings found. Create the first job posting to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jobPostings->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $jobPostings->links() }}
        </div>
        @endif
    </x-card>
</div>
@endsection
