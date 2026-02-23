@extends('layouts.app')

@section('title', 'My Dashboard - HRMS')
@section('page-title', 'My Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Welcome back, {{ $employee->user->name }}!</h2>
        <p class="text-blue-100">{{ $employee->position ?? 'Employee' }} - {{ $employee->department?->name ?? 'No Department' }}</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card 
            title="Present Days (This Month)" 
            :value="$presentDays" 
            icon="check" 
            color="green"
        />
        <x-stat-card 
            title="Absent Days (This Month)" 
            :value="$absentDays" 
            icon="clock" 
            color="red"
        />
        <x-stat-card 
            title="Leave Days Used" 
            :value="$leaveDays" 
            icon="calendar" 
            color="yellow"
        />
        <x-stat-card 
            title="Latest Net Pay" 
            value="${{ number_format($latestPayroll?->net_pay ?? 0, 2) }}" 
            icon="money" 
            color="blue"
        />
    </div>

    <!-- Leave Balance -->
    <x-card>
        <x-slot name="header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Leave Balance</h3>
                <a href="{{ route('leaves.create') }}" class="text-sm text-blue-600 hover:text-blue-800">Request Leave</a>
            </div>
        </x-slot>
        <div class="space-y-4">
            @foreach($leaveBalance as $balance)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">{{ $balance['leave_type']->name }}</span>
                        <span class="text-sm text-gray-600">{{ $balance['remaining'] }} / {{ $balance['total'] }} days</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div 
                            class="h-2.5 rounded-full {{ $balance['remaining'] < 3 ? 'bg-red-500' : 'bg-blue-500' }}" 
                            style="width: {{ $balance['total'] > 0 ? ($balance['remaining'] / $balance['total']) * 100 : 0 }}%"
                        ></div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-card>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Today's Attendance -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Today's Attendance</h3>
            </x-slot>
            @if($todayAttendance)
                <div class="text-center py-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full {{ $todayAttendance->status === 'present' ? 'bg-green-100' : 'bg-yellow-100' }} mb-4">
                        <svg class="w-10 h-10 {{ $todayAttendance->status === 'present' ? 'text-green-600' : 'text-yellow-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-800">
                        @if($todayAttendance->status === 'present')
                            Clocked In
                        @elseif($todayAttendance->status === 'late')
                            Clocked In (Late)
                        @else
                            {{ ucfirst($todayAttendance->status) }}
                        @endif
                    </p>
                    @if($todayAttendance->clock_in)
                        <p class="text-sm text-gray-500 mt-1">Clock In: {{ \Carbon\Carbon::parse($todayAttendance->clock_in)->format('h:i A') }}</p>
                    @endif
                    @if($todayAttendance->clock_out)
                        <p class="text-sm text-gray-500">Clock Out: {{ \Carbon\Carbon::parse($todayAttendance->clock_out)->format('h:i A') }}</p>
                        <p class="text-sm text-gray-500">Total Hours: {{ $todayAttendance->total_hours }} hrs</p>
                    @endif
                </div>
            @else
                <div class="text-center py-6">
                    <p class="text-gray-500 mb-4">You haven't clocked in today yet.</p>
                    <a href="{{ route('attendance.clock') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Clock In Now
                    </a>
                </div>
            @endif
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
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($holiday->date)->format('l, M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-blue-600">
                                {{ now()->diffInDays(\Carbon\Carbon::parse($holiday->date)) }} days
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No upcoming holidays</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Recent Leave Requests -->
    <x-card>
        <x-slot name="header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Recent Leave Requests</h3>
                <a href="{{ route('leaves.my-requests') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
        </x-slot>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leave Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dates</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentLeaveRequests as $request)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $request->leaveType->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($request->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($request->end_date)->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $request->total_days }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$request->status === 'approved' ? 'green' : ($request->status === 'rejected' ? 'red' : ($request->status === 'pending' ? 'yellow' : 'gray'))">
                                    {{ ucfirst($request->status) }}
                                </x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">No leave requests found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
