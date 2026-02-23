@extends('layouts.app')

@section('title', 'Attendance - HRMS')
@section('page-title', 'Attendance Records')

@section('content')
<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <x-stat-card 
            title="Present" 
            :value="$summary['present'] ?? 0" 
            icon="check" 
            color="green"
        />
        <x-stat-card 
            title="Late" 
            :value="$summary['late'] ?? 0" 
            icon="clock" 
            color="yellow"
        />
        <x-stat-card 
            title="Absent" 
            :value="$summary['absent'] ?? 0" 
            icon="clock" 
            color="red"
        />
        <x-stat-card 
            title="On Leave" 
            :value="$summary['on_leave'] ?? 0" 
            icon="calendar" 
            color="blue"
        />
    </div>

    <!-- Filters -->
    <x-card>
        <form action="{{ route('attendance.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="date">Date</x-label>
                <x-input 
                    type="date" 
                    name="date" 
                    id="date" 
                    :value="request('date', $selectedDate ?? today()->toDateString())"
                />
            </div>
            
            @if(auth()->user()->role !== 'employee')
            <div>
                <x-label for="department_id">Department</x-label>
                <x-select 
                    name="department_id" 
                    id="department_id"
                    :options="$departments->pluck('name', 'id')"
                    :value="request('department_id')"
                    placeholder="All Departments"
                />
            </div>
            <div>
                <x-label for="employee_id">Employee</x-label>
                <x-select 
                    name="employee_id" 
                    id="employee_id"
                    :options="$employees->pluck('user.name', 'id')"
                    :value="request('employee_id')"
                    placeholder="All Employees"
                />
            </div>
            @endif
            
            <div>
                <x-label for="status">Status</x-label>
                <x-select 
                    name="status" 
                    id="status"
                    :options="[
                        'present' => 'Present',
                        'late' => 'Late',
                        'absent' => 'Absent',
                        'half_day' => 'Half Day',
                        'on_leave' => 'On Leave',
                        'holiday' => 'Holiday'
                    ]"
                    :value="request('status')"
                    placeholder="All Status"
                />
            </div>
            <div class="flex items-end">
                <x-button type="submit" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Attendance Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Employee
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Clock In
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Clock Out
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Hours
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        @if(auth()->user()->role !== 'employee')
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                        @endif
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($attendances as $attendance)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold flex-shrink-0">
                                        {{ substr($attendance->employee->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            @if(auth()->user()->role === 'employee')
                                                {{ $attendance->employee->user->name }}
                                            @else
                                                <a href="{{ route('employees.show', $attendance->employee) }}" 
                                                   class="text-blue-600 hover:text-blue-900 hover:underline">
                                                    {{ $attendance->employee->user->name }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $attendance->employee->position ?? 'Employee' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($attendance->date)->format('l') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('h:i A') : '-' }}
                                </div>
                                @if($attendance->clock_in_ip)
                                    <div class="text-xs text-gray-400">
                                        IP: {{ $attendance->clock_in_ip }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('h:i A') : '-' }}
                                </div>
                                @if($attendance->clock_out_ip)
                                    <div class="text-xs text-gray-400">
                                        IP: {{ $attendance->clock_out_ip }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium {{ $attendance->total_hours && $attendance->total_hours < 8 ? 'text-yellow-600' : 'text-gray-900' }}">
                                    {{ $attendance->total_hours ? number_format($attendance->total_hours, 2) : '-' }} hrs
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'present' => 'green',
                                        'late' => 'yellow',
                                        'absent' => 'red',
                                        'half_day' => 'blue',
                                        'on_leave' => 'indigo',
                                        'holiday' => 'purple',
                                    ];
                                    $statusLabels = [
                                        'present' => 'Present',
                                        'late' => 'Late',
                                        'absent' => 'Absent',
                                        'half_day' => 'Half Day',
                                        'on_leave' => 'On Leave',
                                        'holiday' => 'Holiday',
                                    ];
                                @endphp
                                <x-badge :color="$statusColors[$attendance->status] ?? 'gray'">
                                    {{ $statusLabels[$attendance->status] ?? ucfirst($attendance->status) }}
                                </x-badge>
                            </td>
                            @if(auth()->user()->role !== 'employee')
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button 
                                    onclick="document.getElementById('edit-modal-{{ $attendance->id }}').showModal()"
                                    class="text-blue-600 hover:text-blue-900 mr-3"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('attendance.destroy', $attendance) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        Delete
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        
                        @if(auth()->user()->role !== 'employee')
                        <!-- Edit Modal -->
                        <dialog id="edit-modal-{{ $attendance->id }}" class="modal backdrop:bg-black/50">
                            <div class="bg-white rounded-lg p-6 max-w-md mx-auto mt-20">
                                <h4 class="text-lg font-semibold mb-4">Edit Attendance</h4>
                                <form action="{{ route('attendance.update', $attendance) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="grid grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <x-label for="clock_in">Clock In</x-label>
                                            <x-input 
                                                type="time" 
                                                name="clock_in" 
                                                id="clock_in"
                                                :value="$attendance->clock_in"
                                            />
                                        </div>
                                        <div>
                                            <x-label for="clock_out">Clock Out</x-label>
                                            <x-input 
                                                type="time" 
                                                name="clock_out" 
                                                id="clock_out"
                                                :value="$attendance->clock_out"
                                            />
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <x-label for="status">Status</x-label>
                                        <x-select 
                                            name="status" 
                                            id="status"
                                            :options="[
                                                'present' => 'Present',
                                                'late' => 'Late',
                                                'absent' => 'Absent',
                                                'half_day' => 'Half Day',
                                                'on_leave' => 'On Leave',
                                                'holiday' => 'Holiday',
                                            ]"
                                            :value="$attendance->status"
                                        />
                                    </div>
                                    
                                    <div class="mb-4">
                                        <x-label for="notes">Notes</x-label>
                                        <textarea 
                                            name="notes" 
                                            id="notes" 
                                            rows="3" 
                                            class="w-full rounded-lg border-gray-300"
                                        >{{ $attendance->notes }}</textarea>
                                    </div>
                                    
                                    <div class="flex justify-end space-x-2">
                                        <button type="button" onclick="document.getElementById('edit-modal-{{ $attendance->id }}').close()" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                                            Cancel
                                        </button>
                                        <x-button type="submit">Save Changes</x-button>
                                    </div>
                                </form>
                            </div>
                        </dialog>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role !== 'employee' ? 7 : 6 }}" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="mt-2 text-gray-500">No attendance records found for the selected date</p>
                                @if(auth()->user()->role === 'employee')
                                    <a href="{{ route('attendance.clock') }}" class="mt-4 inline-block px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        Clock In Now
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($attendances->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $attendances->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
