@extends('layouts.app')

@section('title', 'Goals - Performance Management')
@section('page-title', 'Goals')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Performance Goals</h2>
            <p class="text-sm text-gray-500">Track and manage employee goals</p>
        </div>
        @can('create', \App\Models\Goal::class)
        <a href="{{ route('performance.goals.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + New Goal
        </a>
        @endcan
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card title="Total Goals" :value="$goals->count()" icon="document" color="blue" />
        <x-stat-card title="In Progress" :value="$goals->where('status', 'in_progress')->count()" icon="clock" color="yellow" />
        <x-stat-card title="Achieved" :value="$goals->where('status', 'achieved')->count()" icon="check" color="green" />
        <x-stat-card title="Overdue" :value="$goals->where('due_date', '<', now())->whereIn('status', ['pending', 'in_progress'])->count()" icon="clock" color="red" />
    </div>

    <!-- Goals List -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Goal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created By</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($goals as $goal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $goal->goal_name }}</div>
                                <div class="text-xs text-gray-500">{{ Str::limit($goal->description, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $goal->employee->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $goal->employee->position }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm {{ $goal->isOverdue() ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                    {{ $goal->due_date->format('M d, Y') }}
                                </div>
                                @if($goal->isOverdue())
                                    <span class="text-xs text-red-500">Overdue</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$goal->status_color">
                                    {{ ucfirst(str_replace('_', ' ', $goal->status)) }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $goal->createdBy->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('performance.goals.show', $goal) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                @can('update', $goal)
                                    <a href="{{ route('performance.goals.edit', $goal) }}" class="text-gray-600 hover:text-gray-900 ml-3">Edit</a>
                                @endcan
                                @can('delete', $goal)
                                    <form action="{{ route('performance.goals.destroy', $goal) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Delete this goal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                No goals found. Create the first goal to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
