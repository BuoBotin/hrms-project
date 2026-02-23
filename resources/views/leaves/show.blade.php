@extends('layouts.app')

@section('title', 'Leave Request Details - HRMS')
@section('page-title', 'Leave Request Details')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('leaves.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Leave Requests
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <x-card>
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Leave Request</h3>
                        <p class="text-gray-500">{{ $leaveRequest->employee->user->name }}</p>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'approved' => 'bg-green-100 text-green-700',
                            'rejected' => 'bg-red-100 text-red-700',
                            'cancelled' => 'bg-gray-100 text-gray-700',
                        ];
                    @endphp
                    <span class="px-3 py-1 text-sm rounded-full {{ $statusColors[$leaveRequest->status] ?? 'bg-gray-100' }}">
                        {{ ucfirst($leaveRequest->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-500">Leave Type</label>
                        <p class="text-gray-900">{{ $leaveRequest->leaveType?->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Total Days</label>
                        <p class="text-gray-900">{{ $leaveRequest->total_days }} day(s)</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Start Date</label>
                        <p class="text-gray-900">{{ \Carbon\Carbon::parse($leaveRequest->start_date)->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">End Date</label>
                        <p class="text-gray-900">{{ \Carbon\Carbon::parse($leaveRequest->end_date)->format('M d, Y') }}</p>
                    </div>
                    <div class="col-span-2">
                        <label class="text-sm text-gray-500">Reason</label>
                        <p class="text-gray-900">{{ $leaveRequest->reason }}</p>
                    </div>
                    @if($leaveRequest->handover_notes)
                        <div class="col-span-2">
                            <label class="text-sm text-gray-500">Handover Notes</label>
                            <p class="text-gray-900">{{ $leaveRequest->handover_notes }}</p>
                        </div>
                    @endif
                </div>

                @if($leaveRequest->attachment_path)
                    <div class="mt-4 border-t pt-4">
                        <label class="text-sm text-gray-500">Attachment</label>
                        <div class="mt-1">
                            <a href="{{ asset('storage/' . $leaveRequest->attachment_path) }}" target="_blank"
                               class="text-blue-600 hover:text-blue-700 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                View Attachment
                            </a>
                        </div>
                    </div>
                @endif
            </x-card>

            <!-- Approval History -->
            @if($leaveRequest->approved_at || $leaveRequest->approval_remarks)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-4">Approval Details</h4>
                    <div class="space-y-3">
                        @if($leaveRequest->approvedBy)
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span class="text-blue-700 font-semibold">{{ substr($leaveRequest->approvedBy->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-gray-900">{{ $leaveRequest->approvedBy->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $leaveRequest->approved_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endif
                        @if($leaveRequest->approval_remarks)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <p class="text-gray-700">{{ $leaveRequest->approval_remarks }}</p>
                            </div>
                        @endif
                    </div>
                </x-card>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Actions -->
            @if($leaveRequest->status === 'pending')
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-4">Actions</h4>

                    @can('approve', $leaveRequest)
                        <form action="{{ route('leaves.approve', $leaveRequest) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Approval Remarks (optional)</label>
                                <textarea name="approval_remarks" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
                            </div>
                            <x-button type="submit" class="w-full bg-green-600 hover:bg-green-700">Approve Request</x-button>
                        </form>

                        <hr class="my-4">

                        <form action="{{ route('leaves.reject', $leaveRequest) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Reason (required)</label>
                                <textarea name="approval_remarks" rows="2" class="w-full rounded-lg border-gray-300" required></textarea>
                            </div>
                            <x-button type="submit" variant="danger" class="w-full">Reject Request</x-button>
                        </form>
                    @endcan

                    @can('update', $leaveRequest)
                        <hr class="my-4">
                        <form action="{{ route('leaves.cancel', $leaveRequest) }}" method="POST">
                            @csrf
                            <x-button type="submit" variant="secondary" class="w-full">Cancel Request</x-button>
                        </form>
                    @endcan
                </x-card>
            @endif

            @can('delete', $leaveRequest)
                <x-card>
                    <h4 class="font-semibold text-gray-900 mb-2 text-red-600">Danger Zone</h4>
                    <form action="{{ route('leaves.destroy', $leaveRequest) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this leave request?')">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" class="w-full">Delete Request</x-button>
                    </form>
                </x-card>
            @endcan
        </div>
    </div>
</div>
@endsection
