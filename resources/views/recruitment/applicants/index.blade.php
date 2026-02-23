@extends('layouts.app')

@section('title', 'Applicants - Recruitment')
@section('page-title', 'Job Applicants')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Applicants</h2>
            <p class="text-sm text-gray-500">Track and manage job applicants</p>
        </div>
        <a href="{{ route('recruitment.jobs.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
            ← Back to Jobs
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
        <x-stat-card title="Total" :value="$applicants->total()" icon="users" color="blue" />
        <x-stat-card title="New" :value="$applicants->where('status', 'new')->count()" icon="clock" color="green" />
        <x-stat-card title="Screening" :value="$applicants->where('status', 'screening')->count()" icon="search" color="yellow" />
        <x-stat-card title="Interview" :value="$applicants->where('status', 'interview')->count()" icon="calendar" color="purple" />
        <x-stat-card title="Hired" :value="$applicants->where('status', 'hired')->count()" icon="check" color="blue" />
    </div>

    <!-- Filters -->
    <x-card>
        <form action="{{ route('recruitment.applicants.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="search">Search</x-label>
                <x-input type="text" name="search" id="search" :value="request('search')" placeholder="Applicant name..." />
            </div>
            <div>
                <x-label for="job_posting_id">Job Position</x-label>
                <x-select name="job_posting_id" id="job_posting_id" :options="$jobs->pluck('title', 'id')" :value="request('job_posting_id')" placeholder="All Jobs" />
            </div>
            <div>
                <x-label for="status">Status</x-label>
                <x-select name="status" id="status" :options="[
                    'new' => 'New',
                    'screening' => 'Screening',
                    'interview' => 'Interview',
                    'offer' => 'Offer',
                    'hired' => 'Hired',
                    'rejected' => 'Rejected'
                ]" :value="request('status')" placeholder="All Status" />
            </div>
            <div class="flex items-end">
                <x-button type="submit" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Applicants Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applicant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Applied Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($applicants as $applicant)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $applicant->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $applicant->email }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $applicant->jobPosting?->title ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $applicant->applied_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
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
                                <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$applicant->status] ?? 'bg-gray-100' }}">
                                    {{ ucfirst($applicant->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('recruitment.applicants.show', $applicant) }}" class="text-blue-600 hover:text-blue-900">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No applicants found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
