@extends('layouts.app')

@section('title', 'Leave Requests - HRMS')
@section('page-title', 'Leave Requests')

@section('content')
<div class="space-y-6">
    <!-- Action Buttons -->
    <div class="flex justify-between items-center">
        <div class="flex gap-2">
            <a href="{{ route('leaves.my-requests') }}"
               class="px-4 py-2 {{ request()->routeIs('leaves.my-requests') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg hover:bg-blue-50">
                My Requests
            </a>
            @can('viewAny', \App\Models\LeaveRequest::class)
                <a href="{{ route('leaves.index') }}"
                   class="px-4 py-2 {{ request()->routeIs('leaves.index') && !request()->routeIs('leaves.my-requests') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg hover:bg-blue-50">
                    All Requests
                </a>
                <a href="{{ route('leaves.approval') }}"
                   class="px-4 py-2 {{ request()->routeIs('leaves.approval') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg hover:bg-blue-50">
                    Approvals
                    @php $pendingCount = \App\Models\LeaveRequest::pending()->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="ml-1 px-2 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
                
                <!-- Export Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Export
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50" style="display: none;">
                        <a href="{{ route('leaves.export.excel', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                            📊 Excel (.xlsx)
                        </a>
                        <a href="{{ route('leaves.export.csv', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                            📄 CSV (.csv)
                        </a>
                        <a href="{{ route('leaves.export.pdf', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 border-t">
                            📕 PDF (.pdf)
                        </a>
                    </div>
                </div>
            @endcan
        </div>
        @can('create', \App\Models\LeaveRequest::class)
            <a href="{{ route('leaves.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + New Leave Request
            </a>
        @endcan
    </div>

    <!-- Filter Section -->
    <x-card>
        <form action="{{ route('leaves.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @can('viewAny', \App\Models\LeaveRequest::class)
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
            @endcan

            <div>
                <x-label for="leave_type_id">Leave Type</x-label>
                <x-select 
                    name="leave_type_id" 
                    id="leave_type_id"
                    :options="$leaveTypes->pluck('name', 'id')"
                    :value="request('leave_type_id')"
                    placeholder="All Types"
                />
            </div>

            <div>
                <x-label for="status">Status</x-label>
                <x-select 
                    name="status" 
                    id="status"
                    :options="[
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled'
                    ]"
                    :value="request('status')"
                    placeholder="All Status"
                />
            </div>

            <div>
                <x-label for="start_date">From Date</x-label>
                <x-input 
                    type="date" 
                    name="start_date" 
                    id="start_date"
                    :value="request('start_date')"
                />
            </div>

            <div>
                <x-label for="end_date">To Date</x-label>
                <x-input 
                    type="date" 
                    name="end_date" 
                    id="end_date"
                    :value="request('end_date')"
                />
            </div>

            <div class="md:col-span-4 flex gap-2">
                <x-button type="submit">Apply Filters</x-button>
                <a href="{{ route('leaves.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Clear
                </a>
            </div>
        </form>
    </x-card>

    <!-- Leave Requests Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Employee
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Leave Type
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Dates
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Days
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Reason
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Approved By
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($leaveRequests as $request)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold flex-shrink-0">
                                        {{ substr($request->employee->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            @can('view', $request)
                                                <a href="{{ route('employees.show', $request->employee) }}" 
                                                   class="text-blue-600 hover:text-blue-900 hover:underline">
                                                    {{ $request->employee->user->name }}
                                                </a>
                                            @else
                                                {{ $request->employee->user->name }}
                                            @endcan
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $request->employee->position ?? 'Employee' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $request->leaveType->name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $request->leaveType->is_paid ? 'Paid' : 'Unpaid' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($request->start_date)->format('M d, Y') }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    to {{ \Carbon\Carbon::parse($request->end_date)->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $request->total_days }}</span>
                                <span class="text-xs text-gray-500">days</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $request->reason }}">
                                    {{ Str::limit($request->reason, 40) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'yellow',
                                        'approved' => 'green',
                                        'rejected' => 'red',
                                        'cancelled' => 'gray',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'approved' => 'Approved',
                                        'rejected' => 'Rejected',
                                        'cancelled' => 'Cancelled',
                                    ];
                                @endphp
                                <x-badge :color="$statusColors[$request->status] ?? 'gray'">
                                    {{ $statusLabels[$request->status] ?? ucfirst($request->status) }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($request->approvedBy)
                                    <div class="text-sm text-gray-900">{{ $request->approvedBy->name }}</div>
                                    @if($request->approved_at)
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($request->approved_at)->format('M d, Y') }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @can('approve', $request)
                                    <button 
                                        onclick="document.getElementById('approve-modal-{{ $request->id }}').showModal()"
                                        class="text-green-600 hover:text-green-900 mr-3"
                                    >
                                        Approve
                                    </button>
                                    <button 
                                        onclick="document.getElementById('reject-modal-{{ $request->id }}').showModal()"
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        Reject
                                    </button>

                                    <!-- Approve Modal -->
                                    <dialog id="approve-modal-{{ $request->id }}" class="modal backdrop:bg-black/50">
                                        <div class="bg-white rounded-lg p-6 max-w-md mx-auto mt-20">
                                            <h4 class="text-lg font-semibold mb-4">Approve Leave Request</h4>
                                            <form action="{{ route('leaves.approve', $request) }}" method="POST">
                                                @csrf
                                                <div class="mb-4">
                                                    <x-label for="approval_remarks">Approval Remarks (Optional)</x-label>
                                                    <textarea name="approval_remarks" rows="3" class="w-full rounded-lg border-gray-300" placeholder="Congratulations! Enjoy your time off."></textarea>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button type="button" onclick="document.getElementById('approve-modal-{{ $request->id }}').close()" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                                                        Cancel
                                                    </button>
                                                    <x-button type="submit">Approve</x-button>
                                                </div>
                                            </form>
                                        </div>
                                    </dialog>

                                    <!-- Reject Modal -->
                                    <dialog id="reject-modal-{{ $request->id }}" class="modal backdrop:bg-black/50">
                                        <div class="bg-white rounded-lg p-6 max-w-md mx-auto mt-20">
                                            <h4 class="text-lg font-semibold mb-4 text-red-600">Reject Leave Request</h4>
                                            <form action="{{ route('leaves.reject', $request) }}" method="POST">
                                                @csrf
                                                <div class="mb-4">
                                                    <x-label for="approval_remarks" required>Reason for Rejection</x-label>
                                                    <textarea name="approval_remarks" rows="3" class="w-full rounded-lg border-gray-300" required placeholder="Please provide a reason for rejection..."></textarea>
                                                </div>
                                                <div class="flex justify-end space-x-2">
                                                    <button type="button" onclick="document.getElementById('reject-modal-{{ $request->id }}').close()" class="px-4 py-2 border rounded-lg hover:bg-gray-50">
                                                        Cancel
                                                    </button>
                                                    <x-button type="submit" variant="danger">Reject</x-button>
                                                </div>
                                            </form>
                                        </div>
                                    </dialog>
                                @else
                                    <a href="{{ route('leaves.show', $request) }}" class="text-blue-600 hover:text-blue-900">
                                        View
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="mt-2 text-gray-500">No leave requests found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leaveRequests->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
