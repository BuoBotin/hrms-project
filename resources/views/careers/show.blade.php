@extends('layouts.app')

@section('title', $job->title . ' - Careers')
@section('page-title', $job->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <x-card>
        <!-- Job Header -->
        <div class="border-b pb-6 mb-6">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $job->title }}</h2>
                    <p class="text-gray-600 mt-1">{{ $job->department?->name ?? 'All Departments' }}</p>
                </div>
                <span class="px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-700">
                    {{ ucfirst(str_replace('_', ' ', $job->type)) }}
                </span>
            </div>
        </div>

        <!-- Job Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Location</h4>
                <p class="text-gray-900 mt-1">{{ $job->location }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Posted Date</h4>
                <p class="text-gray-900 mt-1">{{ $job->posted_date->format('M d, Y') }}</p>
            </div>
            @if($job->salary_range)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Salary Range</h4>
                    <p class="text-gray-900 mt-1">{{ $job->salary_range }}</p>
                </div>
            @endif
            @if($job->positions && $job->positions > 1)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Positions Available</h4>
                    <p class="text-gray-900 mt-1">{{ $job->positions }}</p>
                </div>
            @endif
            @if($job->closing_date)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Application Deadline</h4>
                    <p class="text-gray-900 mt-1">{{ $job->closing_date->format('M d, Y') }}</p>
                </div>
            @endif
        </div>

        <!-- Job Description -->
        <div class="border-t pt-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Job Description</h3>
            <div class="text-gray-700 whitespace-pre-line">{{ $job->description }}</div>
        </div>

        @if($job->requirements)
            <div class="border-t pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Requirements</h3>
                <div class="text-gray-700 whitespace-pre-line">{{ $job->requirements }}</div>
            </div>
        @endif

        @if($job->responsibilities)
            <div class="border-t pt-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Responsibilities</h3>
                <div class="text-gray-700 whitespace-pre-line">{{ $job->responsibilities }}</div>
            </div>
        @endif

        <!-- Apply Button -->
        <div class="border-t pt-6 mt-6">
            @if($job->status === 'published')
                <a href="{{ route('careers.apply', $job) }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Apply Now
                </a>
            @else
                <span class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-500 rounded-lg font-medium">
                    Applications Closed
                </span>
            @endif
        </div>
    </x-card>

    <!-- Back Link -->
    <div class="mt-6">
        <a href="{{ route('careers.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to All Jobs
        </a>
    </div>
</div>
@endsection
