@extends('layouts.app')

@section('title', 'Leave Approval - HRMS')
@section('page-title', 'Leave Approval Queue')

@section('content')
<div class="space-y-6">
    @if($pendingRequests->isEmpty())
        <x-alert type="success">
            No pending leave requests to approve.
        </x-alert>
    @endif

    @foreach($pendingRequests as $request)
        <x-card>
            <div class="flex items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white text-lg font-semibold">
                        {{ substr($request->employee->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $request->employee->user->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $request->employee->position ?? 'Employee' }} - {{ $request->employee->department?->name ?? 'No Department' }}</p>
                        
                        <div class="mt-3 space-y-1 text-sm">
                            <p><span class="text-gray-500">Leave Type:</span> <span class="font-medium">{{ $request->leaveType->name }}</span></p>
                            <p><span class="text-gray-500">Dates:</span> <span class="font-medium">{{ \Carbon\Carbon::parse($request->start_date)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($request->end_date)->format('M d, Y') }}</span></p>
                            <p><span class="text-gray-500">Total Days:</span> <span class="font-medium">{{ $request->total_days }}</span></p>
                            <p><span class="text-gray-500">Reason:</span></p>
                            <p class="ml-4 text-gray-600 italic">{{ $request->reason }}</p>
                            @if($request->handover_notes)
                                <p><span class="text-gray-500">Handover Notes:</span></p>
                                <p class="ml-4 text-gray-600">{{ $request->handover_notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col space-y-2">
                    <form action="{{ route('leaves.approve', $request) }}" method="POST">
                        @csrf
                        <input type="hidden" name="approval_remarks" value="Approved">
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Approve
                        </button>
                    </form>
                    <button 
                        onclick="document.getElementById('reject-modal-{{ $request->id }}').showModal()"
                        class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                    >
                        Reject
                    </button>
                </div>
            </div>

            <!-- Reject Modal -->
            <dialog id="reject-modal-{{ $request->id }}" class="modal backdrop:bg-black/50">
                <div class="bg-white rounded-lg p-6 max-w-md mx-auto mt-20">
                    <h4 class="text-lg font-semibold mb-4">Reject Leave Request</h4>
                    <form action="{{ route('leaves.reject', $request) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <x-label for="approval_remarks">Reason for rejection</x-label>
                            <textarea name="approval_remarks" rows="3" class="w-full rounded-lg border-gray-300" required></textarea>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" onclick="document.getElementById('reject-modal-{{ $request->id }}').close()" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                        </div>
                    </form>
                </div>
            </dialog>
        </x-card>
    @endforeach

    @if($pendingRequests->hasPages())
        <div class="flex justify-center">
            {{ $pendingRequests->links() }}
        </div>
    @endif
</div>
@endsection
