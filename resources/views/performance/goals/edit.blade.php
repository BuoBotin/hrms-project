@extends('layouts.app')

@section('title', 'Edit Goal')
@section('page-title', 'Edit Goal')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('performance.goals.show', $goal) }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Goal Details
        </a>
    </div>

    <x-card>
        <form action="{{ route('performance.goals.update', $goal) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <x-label for="employee_id" required>Employee</x-label>
                <x-select name="employee_id" id="employee_id" :options="$employees->pluck('user.name', 'id')" :value="old('employee_id', $goal->employee_id)" required />
            </div>

            <div>
                <x-label for="goal_name" required>Goal Name</x-label>
                <x-input type="text" name="goal_name" id="goal_name" :value="old('goal_name', $goal->goal_name)" required />
            </div>

            <div>
                <x-label for="description">Description</x-label>
                <textarea name="description" id="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $goal->description) }}</textarea>
            </div>

            <div>
                <x-label for="due_date" required>Due Date</x-label>
                <x-input type="date" name="due_date" id="due_date" :value="old('due_date', $goal->due_date->format('Y-m-d'))" required />
            </div>

            <div>
                <x-label for="status" required>Status</x-label>
                <x-select name="status" id="status" :options="[
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'achieved' => 'Achieved',
                    'not_achieved' => 'Not Achieved'
                ]" :value="old('status', $goal->status)" required />
            </div>

            @if(auth()->user()->role !== 'employee')
                <div>
                    <x-label for="review_comments">Review Comments</x-label>
                    <textarea name="review_comments" id="review_comments" rows="3" class="w-full rounded-lg border-gray-300">{{ old('review_comments', $goal->review_comments) }}</textarea>
                </div>
            @endif

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('performance.goals.show', $goal) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Update Goal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
