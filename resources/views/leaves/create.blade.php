@extends('layouts.app')

@section('title', 'Request Leave - HRMS')
@section('page-title', 'Request Leave')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card>
        <form action="{{ route('leaves.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <x-label for="leave_type_id" required>Leave Type</x-label>
                <x-select 
                    name="leave_type_id" 
                    id="leave_type_id"
                    :options="$leaveTypes->pluck('name', 'id')"
                    placeholder="Select leave type..."
                    required
                />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="start_date" required>Start Date</x-label>
                    <x-input type="date" name="start_date" id="start_date" required />
                </div>
                <div>
                    <x-label for="end_date" required>End Date</x-label>
                    <x-input type="date" name="end_date" id="end_date" required />
                </div>
            </div>

            <div>
                <x-label for="reason" required>Reason</x-label>
                <textarea name="reason" id="reason" rows="4" class="w-full rounded-lg border-gray-300" required placeholder="Please provide a reason for your leave request..."></textarea>
            </div>

            <div>
                <x-label for="handover_notes">Handover Notes (Optional)</x-label>
                <textarea name="handover_notes" id="handover_notes" rows="3" class="w-full rounded-lg border-gray-300" placeholder="Describe any pending tasks or handover instructions..."></textarea>
            </div>

            <div>
                <x-label for="attachment">Attachment (Optional)</x-label>
                <input type="file" name="attachment" id="attachment" class="w-full rounded-lg border-gray-300" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" />
                <p class="mt-1 text-sm text-gray-500">Medical certificate or supporting documents (max 5MB)</p>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('leaves.my-requests') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Submit Request</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
