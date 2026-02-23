@extends('layouts.app')

@section('title', 'Team Dashboard - HRMS')
@section('page-title', 'Team Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card 
            title="Team Members" 
            :value="$totalTeamMembers" 
            icon="users" 
            color="blue"
        />
        <x-stat-card 
            title="Present Today" 
            :value="$presentToday" 
            icon="check" 
            color="green"
        />
        <x-stat-card 
            title="Pending Approvals" 
            :value="$pendingLeaves" 
            icon="document" 
            color="yellow"
        />
    </div>

    <!-- Team Attendance Today -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Team Attendance Today</h3>
        </x-slot>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Hours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($teamAttendance as $attendance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-semibold">
                                        {{ substr($attendance->employee->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $attendance->employee->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $attendance->employee->position }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $attendance->total_hours ?? '-' }} hrs
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$attendance->status === 'present' ? 'green' : ($attendance->status === 'late' ? 'yellow' : 'red')">
                                    {{ ucfirst($attendance->status) }}
                                </x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No attendance records for today</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Pending Leave Approvals -->
    <x-card>
        <x-slot name="header">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Pending Leave Approvals</h3>
                <a href="{{ route('leaves.approval') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
            </div>
        </x-slot>
        <div class="space-y-3">
            @forelse($pendingLeaveRequests as $request)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                            {{ substr($request->employee->user->name, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-800">{{ $request->employee->user->name }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $request->leaveType->name }} • 
                                {{ \Carbon\Carbon::parse($request->start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($request->end_date)->format('M d') }}
                                ({{ $request->total_days }} days)
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <form action="{{ route('leaves.approve', $request) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                                Approve
                            </button>
                        </form>
                        <button 
                            onclick="document.getElementById('reject-modal-{{ $request->id }}').showModal()"
                            class="px-3 py-1.5 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700"
                        >
                            Reject
                        </button>
                    </div>
                </div>

                <!-- Reject Modal -->
                <dialog id="reject-modal-{{ $request->id }}" class="modal">
                    <form method="dialog" class="bg-white rounded-lg p-6 max-w-md">
                        <h4 class="text-lg font-semibold mb-4">Reject Leave Request</h4>
                        <form action="{{ route('leaves.reject', $request) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Reason for rejection</label>
                                <textarea name="approval_remarks" rows="3" class="w-full rounded-lg border-gray-300" required></textarea>
                            </div>
                            <div class="flex justify-end space-x-2">
                                <button type="button" onclick="document.getElementById('reject-modal-{{ $request->id }}').close()" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                            </div>
                        </form>
                    </form>
                </dialog>
            @empty
                <p class="text-gray-500 text-center py-4">No pending leave requests</p>
            @endforelse
        </div>
    </x-card>
</div>
@endsection
