@extends('layouts.app')

@section('title', 'Dashboard - HRMS')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <x-stat-card 
            title="Total Employees" 
            :value="$totalEmployees" 
            icon="users" 
            color="blue"
            change="+12 this month"
            change-type="positive"
        />
        <x-stat-card 
            title="Present Today" 
            :value="$presentToday" 
            icon="check" 
            color="green"
        />
        <x-stat-card 
            title="Absent Today" 
            :value="$absentToday" 
            icon="clock" 
            color="red"
        />
        <x-stat-card 
            title="Pending Leaves" 
            :value="$pendingLeaves" 
            icon="document" 
            color="yellow"
        />
        <x-stat-card 
            title="On Leave" 
            :value="$onLeaveToday" 
            icon="calendar" 
            color="purple"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Department Distribution Chart -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Department Distribution</h3>
            </x-slot>
            <div class="h-64">
                <canvas id="departmentChart"></canvas>
            </div>
            <script>
                new Chart(document.getElementById('departmentChart'), {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($departmentStats->pluck('name')) !!},
                        datasets: [{
                            data: {!! json_encode($departmentStats->pluck('count')) !!},
                            backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'],
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right' }
                        }
                    }
                });
            </script>
        </x-card>

        <!-- Attendance Trend Chart -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Attendance Trend (6 Months)</h3>
            </x-slot>
            <div class="h-64">
                <canvas id="attendanceChart"></canvas>
            </div>
            <script>
                new Chart(document.getElementById('attendanceChart'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($attendanceTrend->pluck('month')->map(fn($m) => \Carbon\Carbon::parse($m . '-01')->format('M Y'))) !!},
                        datasets: [{
                            label: 'Present',
                            data: {!! json_encode($attendanceTrend->pluck('present')) !!},
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Absent',
                            data: {!! json_encode($attendanceTrend->pluck('absent')) !!},
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            </script>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Leave Requests -->
        <x-card>
            <x-slot name="header">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Leave Requests</h3>
                    <a href="{{ route('leaves.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                </div>
            </x-slot>
            <div class="space-y-3">
                @forelse($recentLeaveRequests as $request)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                                {{ substr($request->employee->user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-800">{{ $request->employee->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $request->leaveType->name }} - {{ $request->total_days }} days</p>
                            </div>
                        </div>
                        <x-badge :color="$request->status === 'approved' ? 'green' : ($request->status === 'rejected' ? 'red' : 'yellow')">
                            {{ ucfirst($request->status) }}
                        </x-badge>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No leave requests</p>
                @endforelse
            </div>
        </x-card>

        <!-- Upcoming Holidays -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Upcoming Holidays</h3>
            </x-slot>
            <div class="space-y-3">
                @forelse($upcomingHolidays as $holiday)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $holiday->name }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($holiday->date)->format('M d, Y') }} - {{ ucfirst($holiday->type) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-blue-600">
                                {{ now()->diffInDays(\Carbon\Carbon::parse($holiday->date)) }} days
                            </p>
                            <p class="text-xs text-gray-500">away</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No upcoming holidays</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Recent Activities -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Recent Activities</h3>
        </x-slot>
        <div class="space-y-3">
            @forelse($recentActivities as $activity)
                <div class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        @if($activity['type'] === 'new_employee')
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ $activity['title'] }}</p>
                        <p class="text-sm text-gray-600">{{ $activity['description'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($activity['created_at'])->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">No recent activities</p>
            @endforelse
        </div>
    </x-card>
</div>
@endsection
