@extends('layouts.app')

@section('title', 'Edit Job Posting')
@section('page-title', 'Edit Job Posting')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('recruitment.jobs.show', $job) }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Job Details
        </a>
    </div>

    <x-card>
        <form action="{{ route('recruitment.jobs.update', $job) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="department_id">Department</x-label>
                    <x-select name="department_id" id="department_id" :options="$departments->pluck('name', 'id')" :value="old('department_id', $job->department_id)" placeholder="Select department" />
                </div>
                <div>
                    <x-label for="title" required>Job Title</x-label>
                    <x-input type="text" name="title" id="title" :value="old('title', $job->title)" required />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="location" required>Location</x-label>
                    <x-input type="text" name="location" id="location" :value="old('location', $job->location)" required />
                </div>
                <div>
                    <x-label for="type" required>Employment Type</x-label>
                    <x-select name="type" id="type" :options="[
                        'full_time' => 'Full Time',
                        'part_time' => 'Part Time',
                        'contract' => 'Contract',
                        'internship' => 'Internship'
                    ]" :value="old('type', $job->type)" required />
                </div>
            </div>

            <div>
                <x-label for="salary_range">Salary Range</x-label>
                <x-input type="text" name="salary_range" id="salary_range" :value="old('salary_range', $job->salary_range)" placeholder="e.g., $50,000 - $70,000" />
            </div>

            <div>
                <x-label for="positions">Number of Positions</x-label>
                <x-input type="number" name="positions" id="positions" :value="old('positions', $job->positions)" min="1" />
            </div>

            <div>
                <x-label for="description" required>Job Description</x-label>
                <textarea name="description" id="description" rows="6" class="w-full rounded-lg border-gray-300" required>{{ old('description', $job->description) }}</textarea>
            </div>

            <div>
                <x-label for="requirements">Requirements</x-label>
                <textarea name="requirements" id="requirements" rows="4" class="w-full rounded-lg border-gray-300">{{ old('requirements', $job->requirements) }}</textarea>
            </div>

            <div>
                <x-label for="responsibilities">Responsibilities</x-label>
                <textarea name="responsibilities" id="responsibilities" rows="4" class="w-full rounded-lg border-gray-300">{{ old('responsibilities', $job->responsibilities) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="posted_date" required>Posted Date</x-label>
                    <x-input type="date" name="posted_date" id="posted_date" :value="old('posted_date', $job->posted_date->format('Y-m-d'))" required />
                </div>
                <div>
                    <x-label for="closing_date">Closing Date</x-label>
                    <x-input type="date" name="closing_date" id="closing_date" :value="old('closing_date', $job->closing_date?->format('Y-m-d'))" />
                </div>
            </div>

            <div>
                <x-label for="status" required>Status</x-label>
                <x-select name="status" id="status" :options="[
                    'draft' => 'Draft',
                    'published' => 'Published',
                    'closed' => 'Closed'
                ]" :value="old('status', $job->status)" required />
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('recruitment.jobs.show', $job) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Update Job Posting</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
