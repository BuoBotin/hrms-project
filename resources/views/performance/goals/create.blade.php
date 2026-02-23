@extends('layouts.app')

@section('title', 'Create Goal')
@section('page-title', 'Create Goal')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{ 
    status: 'pending',
    dueDate: '',
    isOverdue() {
        if (!this.dueDate) return false;
        return new Date(this.dueDate) < new Date();
    }
}">
    <x-card>
        <form action="{{ route('performance.goals.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <x-label for="employee_id" required>Employee</x-label>
                <x-select 
                    name="employee_id" 
                    id="employee_id"
                    :options="$employees->pluck('user.name', 'id')"
                    :value="old('employee_id')"
                    required
                    placeholder="Select employee..."
                />
            </div>

            <div>
                <x-label for="goal_name" required>Goal Name</x-label>
                <x-input 
                    type="text" 
                    name="goal_name" 
                    id="goal_name"
                    :value="old('goal_name')"
                    required
                    placeholder="e.g., Complete Laravel Certification"
                />
            </div>

            <div>
                <x-label for="description">Description</x-label>
                <textarea 
                    name="description" 
                    id="description" 
                    rows="4" 
                    class="w-full rounded-lg border-gray-300"
                    placeholder="Describe the goal in detail..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="due_date" required>Due Date</x-label>
                    <x-input 
                        type="date" 
                        name="due_date" 
                        id="due_date"
                        x-model="dueDate"
                        :value="old('due_date')"
                        required
                    />
                    <p x-show="isOverdue()" class="mt-1 text-sm text-red-600">⚠️ This date is in the past</p>
                </div>

                <div>
                    <x-label for="status" required>Status</x-label>
                    <x-select 
                        name="status" 
                        id="status"
                        x-model="status"
                        :options="[
                            'pending' => 'Pending',
                            'in_progress' => 'In Progress',
                            'achieved' => 'Achieved',
                            'not_achieved' => 'Not Achieved'
                        ]"
                        :value="old('status', 'pending')"
                        required
                    />
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('performance.goals.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Create Goal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
