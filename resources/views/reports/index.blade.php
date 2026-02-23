@extends('layouts.app')

@section('title', 'Reports - HRMS')
@section('page-title', 'Analytics & Reports')

@section('content')
<div class="space-y-6">
    <!-- Date Range Filter -->
    <x-card>
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <x-label for="start_date">Start Date</x-label>
                <x-input type="date" name="start_date" id="start_date" :value="$startDate" />
            </div>
            <div>
                <x-label for="end_date">End Date</x-label>
                <x-input type="date" name="end_date" id="end_date" :value="$endDate" />
            </div>
            <x-button type="submit">Generate Report</x-button>
        </form>
    </x-card>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card title="Attendance Rate" value="{{ $attendanceSummary['attendance_rate'] }}%" icon="check" color="green" />
        <x-stat-card title="Total Present" :value="$attendanceSummary['present']" icon="users" color="blue" />
        <x-stat-card title="Total Absent" :value="$attendanceSummary['absent']" icon="clock" color="red" />
        <x-stat-card title="Leave Days Used" :value="$leaveSummary['total_days_taken']" icon="calendar" color="yellow" />
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Attendance Trend -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Attendance Trend</h3>
            </x-slot>
            <div class="h-64">
                <canvas id="attendanceTrendChart"></canvas>
            </div>
            <script>
                new Chart(document.getElementById('attendanceTrendChart'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($attendanceTrend['labels']) !!},
                        datasets: [{
                            label: 'Present',
                            data: {!! json_encode($attendanceTrend['present']) !!},
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4
                        }, {
                            label: 'Absent',
                            data: {!! json_encode($attendanceTrend['absent']) !!},
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'top' } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            </script>
        </x-card>

        <!-- Department Headcount -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Department Headcount</h3>
            </x-slot>
            <div class="h-64">
                <canvas id="departmentChart"></canvas>
            </div>
            <script>
                new Chart(document.getElementById('departmentChart'), {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($departmentHeadcount->pluck('name')) !!},
                        datasets: [{
                            label: 'Employees',
                            data: {!! json_encode($departmentHeadcount->pluck('count')) !!},
                            backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'],
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });
            </script>
        </x-card>
    </div>

    <!-- Turnover Stats -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Employee Turnover</h3>
        </x-slot>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <p class="text-sm text-gray-500">Starting Headcount</p>
                <p class="text-2xl font-bold text-gray-800">{{ $turnoverData['start_count'] }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">New Hires</p>
                <p class="text-2xl font-bold text-green-600">+{{ $turnoverData['new_hires'] }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Terminations</p>
                <p class="text-2xl font-bold text-red-600">-{{ $turnoverData['terminations'] }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Turnover Rate</p>
                <p class="text-2xl font-bold {{ $turnoverData['turnover_rate'] > 10 ? 'text-red-600' : 'text-green-600' }}">{{ $turnoverData['turnover_rate'] }}%</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
