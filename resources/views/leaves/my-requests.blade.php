@extends('layouts.app')

@section('title', 'My Leave Requests - HRMS')
@section('page-title', 'My Leave Requests')

@section('content')
<div class="space-y-6">
    <!-- Leave Balance Summary -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Leave Balance ({{ now()->year }})</h3>
        </x-slot>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($leaveBalance as $balance)
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">{{ $balance['leave_type']->name }}</p>
                    <p class="text-2xl font-bold {{ $balance['remaining'] < 3 ? 'text-red-600' : 'text-green-600' }}">{{ $balance['remaining'] }}</p>
                    <p class="text-xs text-gray-400">of {{ $balance['total'] }} days</p>
                </div>
            @endforeach
        </div>
    </x-card>

    <!-- Leave Requests Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leave Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dates</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Approved By</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($leaveRequests as $request)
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $request->approvedBy?->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($request->status === 'pending')
                                    <form action="{{ route('leaves.cancel', $request) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-900">Cancel</button>
                                    </form>
                                @else
                                    <a href="{{ route('leaves.show', $request) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">No leave requests found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaveRequests->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
