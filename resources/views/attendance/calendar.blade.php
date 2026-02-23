@extends('layouts.app')

@section('title', 'Attendance Calendar - HRMS')
@section('page-title', 'Attendance Calendar')

@section('content')
<div class="space-y-6">
    <!-- Month Navigation -->
    <x-card>
        <div class="flex items-center justify-between">
            <a href="{{ route('attendance.calendar', ['month' => $month - 1, 'year' => $month === 1 ? $year - 1 : $year]) }}"
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="text-xl font-semibold">
                {{ \Carbon\Carbon::create()->month($month)->year($year)->format('F Y') }}
            </h2>
            <a href="{{ route('attendance.calendar', ['month' => $month + 1, 'year' => $month === 12 ? $year + 1 : $year]) }}"
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </x-card>

    <!-- Calendar -->
    <x-card>
        <div class="grid grid-cols-7 gap-px bg-gray-200 border border-gray-200 rounded-lg overflow-hidden">
            <!-- Day Headers -->
            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                <div class="bg-gray-50 px-4 py-3 text-center text-sm font-semibold text-gray-700">
                    {{ $day }}
                </div>
            @endforeach

            <!-- Calendar Days -->
            @foreach($calendarDays as $day)
                <div class="bg-white min-h-[100px] p-2 {{ !$day['is_current_month'] ? 'bg-gray-50' : '' }}">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium {{ $day['is_today'] ? 'bg-blue-500 text-white px-2 py-0.5 rounded-full' : 'text-gray-700' }}">
                            {{ $day['day'] }}
                        </span>
                        @if($day['holiday'])
                            <span class="text-xs text-red-500" title="{{ $day['holiday']->name }}">🏖️</span>
                        @endif
                    </div>

                    @if($day['attendance'])
                        @php
                            $statusColors = [
                                'present' => 'bg-green-100 text-green-700',
                                'late' => 'bg-yellow-100 text-yellow-700',
                                'absent' => 'bg-red-100 text-red-700',
                                'half_day' => 'bg-blue-100 text-blue-700',
                                'holiday' => 'bg-purple-100 text-purple-700',
                                'on_leave' => 'bg-indigo-100 text-indigo-700',
                            ];
                            $statusLabels = [
                                'present' => 'P',
                                'late' => 'L',
                                'absent' => 'A',
                                'half_day' => 'H',
                                'holiday' => 'HOL',
                                'on_leave' => 'LVE',
                            ];
                        @endphp
                        <span class="text-xs px-2 py-1 rounded {{ $statusColors[$day['attendance']->status] ?? 'bg-gray-100' }}">
                            {{ $statusLabels[$day['attendance']->status] ?? $day['attendance']->status }}
                        </span>
                        @if($day['attendance']->total_hours)
                            <div class="text-xs text-gray-500 mt-1">{{ $day['attendance']->total_hours }}h</div>
                        @endif
                    @elseif($day['holiday'])
                        <span class="text-xs text-red-500">{{ Str::limit($day['holiday']->name, 10) }}</span>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Legend -->
        <div class="mt-6 flex flex-wrap gap-4 text-sm">
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-green-100 rounded"></span>
                <span>Present</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-yellow-100 rounded"></span>
                <span>Late</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-red-100 rounded"></span>
                <span>Absent</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-blue-100 rounded"></span>
                <span>Half Day</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-purple-100 rounded"></span>
                <span>Holiday</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-4 h-4 bg-indigo-100 rounded"></span>
                <span>On Leave</span>
            </div>
        </div>
    </x-card>

    <!-- Back Link -->
    <div>
        <a href="{{ route('attendance.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Attendance Records
        </a>
    </div>
</div>
@endsection
