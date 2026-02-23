@extends('layouts.app')

@section('title', $appraisal->type_label)
@section('page-title', 'Performance Appraisal')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $appraisal->type_label }}</h2>
            <p class="text-sm text-gray-500">
                {{ $appraisal->employee->user->name }} • {{ $appraisal->review_period_start }} to {{ $appraisal->review_period_end }}
            </p>
        </div>
        <div class="flex gap-2">
            <x-badge :color="$appraisal->status_color" size="lg">
                {{ ucfirst($appraisal->status) }}
            </x-badge>
            @if($appraisal->status === 'draft' && auth()->id() === $appraisal->reviewer_id)
                <form action="{{ route('performance.appraisals.submit', $appraisal) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Submit</button>
                </form>
            @endif
            @if($appraisal->status === 'submitted' && auth()->id() === $appraisal->employee->user_id)
                <form action="{{ route('performance.appraisals.acknowledge', $appraisal) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Acknowledge</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Overall Rating -->
            <x-card>
                <div class="text-center py-6">
                    <div class="text-5xl font-bold {{ $appraisal->overall_rating >= 4 ? 'text-green-600' : ($appraisal->overall_rating >= 3 ? 'text-blue-600' : 'text-yellow-600') }}">
                        {{ number_format($appraisal->overall_rating ?? 0, 2) }}
                    </div>
                    <p class="text-gray-500 mt-2">out of 5.00</p>
                </div>
            </x-card>

            <!-- Performance Criteria -->
            @if($appraisal->items->count() > 0)
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Performance Criteria</h3>
                </x-slot>
                <div class="space-y-4">
                    @foreach($appraisal->items as $item)
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-medium text-gray-800">{{ $item->category }}</h4>
                                <span class="text-lg font-bold {{ $item->rating_color === 'green' ? 'text-green-600' : ($item->rating_color === 'blue' ? 'text-blue-600' : ($item->rating_color === 'yellow' ? 'text-yellow-600' : 'text-red-600')) }}">
                                    {{ number_format($item->rating ?? 0, 2) }}
                                </span>
                            </div>
                            @if($item->description)
                                <p class="text-sm text-gray-600">{{ $item->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-card>
            @endif

            <!-- Comments -->
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Overall Assessment</h3>
                </x-slot>
                <div class="space-y-4">
                    @if($appraisal->strengths)
                    <div>
                        <h4 class="text-sm font-medium text-green-700 mb-2">Strengths</h4>
                        <p class="text-gray-800">{{ $appraisal->strengths }}</p>
                    </div>
                    @endif

                    @if($appraisal->areas_for_improvement)
                    <div>
                        <h4 class="text-sm font-medium text-yellow-700 mb-2">Areas for Improvement</h4>
                        <p class="text-gray-800">{{ $appraisal->areas_for_improvement }}</p>
                    </div>
                    @endif

                    @if($appraisal->comments)
                    <div>
                        <h4 class="text-sm font-medium text-blue-700 mb-2">Reviewer Comments</h4>
                        <p class="text-gray-800">{{ $appraisal->comments }}</p>
                    </div>
                    @endif

                    @if($appraisal->employee_comments)
                    <div>
                        <h4 class="text-sm font-medium text-purple-700 mb-2">Employee Comments</h4>
                        <p class="text-gray-800">{{ $appraisal->employee_comments }}</p>
                    </div>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Employee</h3>
                </x-slot>
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                        {{ substr($appraisal->employee->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ $appraisal->employee->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $appraisal->employee->position }}</p>
                    </div>
                </div>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Reviewer</h3>
                </x-slot>
                <p class="text-gray-800">{{ $appraisal->reviewer->name }}</p>
                <p class="text-sm text-gray-500">{{ ucfirst($appraisal->reviewer->role) }}</p>
            </x-card>

            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Timeline</h3>
                </x-slot>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500">Created</p>
                        <p class="font-medium">{{ $appraisal->created_at->format('M d, Y') }}</p>
                    </div>
                    @if($appraisal->submitted_at)
                    <div>
                        <p class="text-gray-500">Submitted</p>
                        <p class="font-medium">{{ $appraisal->submitted_at->format('M d, Y') }}</p>
                    </div>
                    @endif
                    @if($appraisal->acknowledged_at)
                    <div>
                        <p class="text-gray-500">Acknowledged</p>
                        <p class="font-medium">{{ $appraisal->acknowledged_at->format('M d, Y') }}</p>
                    </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
