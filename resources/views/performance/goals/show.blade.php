@extends('layouts.app')

@section('title', $goal->goal_name)
@section('page-title', 'Goal Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $goal->goal_name }}</h2>
            <p class="text-sm text-gray-500">Assigned to {{ $goal->employee->user->name }}</p>
        </div>
        <div class="flex gap-2">
            <x-badge :color="$goal->status_color" size="lg">
                {{ ucfirst(str_replace('_', ' ', $goal->status)) }}
            </x-badge>
            @can('update', $goal)
                <a href="{{ route('performance.goals.edit', $goal) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Edit</a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Goal Details -->
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Goal Details</h3>
                </x-slot>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Description</p>
                        <p class="text-gray-800">{{ $goal->description ?? 'No description provided.' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Due Date</p>
                            <p class="text-lg font-semibold {{ $goal->isOverdue() ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $goal->due_date->format('M d, Y') }}
                                @if($goal->isOverdue())
                                    <span class="text-sm">(Overdue)</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Created</p>
                            <p class="text-gray-800">{{ $goal->created_at->format('M d, Y') }}</p>
                        </div>
                        @if($goal->completed_at)
                        <div>
                            <p class="text-sm text-gray-500">Completed</p>
                            <p class="text-gray-800">{{ $goal->completed_at->format('M d, Y') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </x-card>

            @if($goal->review_comments)
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Review Comments</h3>
                </x-slot>
                <p class="text-gray-800">{{ $goal->review_comments }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    By {{ $goal->reviewer?->name ?? 'Unknown' }} on {{ $goal->updated_at->format('M d, Y') }}
                </p>
            </x-card>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Employee</h3>
                </x-slot>
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                        {{ substr($goal->employee->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $goal->employee->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $goal->employee->position }}</p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Created By</h3>
                </x-slot>
                <p class="text-gray-800">{{ $goal->createdBy->name }}</p>
                <p class="text-sm text-gray-500">{{ $goal->created_at->diffForHumans() }}</p>
            </x-card>
        </div>
    </div>
</div>
@endsection
