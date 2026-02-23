@extends('layouts.app')

@section('title', 'Leave Report - Reports')
@section('page-title', 'Leave Report')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Reports
        </a>
    </div>

    <!-- Report Content -->
    <x-card>
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Leave Report</h2>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                </p>
            </div>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Print Report
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leave Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">End Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $leave->employee->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $leave->leaveType?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($leave->start_date)->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $leave->total_days }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $leave->status === 'approved' ? 'bg-green-100 text-green-700' : ($leave->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No leave requests found</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="6" class="px-4 py-3 text-sm text-gray-600">
                            <strong>Total:</strong> {{ $leaveRequests->count() }} leave request(s)
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
</div>
@endsection
