@extends('layouts.app')

@section('title', 'Leave Types Settings - HRMS')
@section('page-title', 'Leave Types Settings')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('settings.company') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Settings
        </a>
    </div>

    <!-- Header -->
    <div class="flex justify-between items-center">
        <p class="text-gray-600">Manage different types of leaves available to employees</p>
        @if(auth()->user()->role === 'admin')
            <button type="button" onclick="document.getElementById('add-leave-type-modal').classList.remove('hidden')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + New Leave Type
            </button>
        @endif
    </div>

    <!-- Leave Types List -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days/Year</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paid</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requires Approval</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Carry Over</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($leaveTypes as $leaveType)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $leaveType->name }}</div>
                                    @if($leaveType->description)
                                        <div class="text-xs text-gray-500">{{ Str::limit($leaveType->description, 40) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leaveType->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $leaveType->days_per_year }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($leaveType->is_paid)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Yes</span>
                                @else
                                    <span class="text-gray-400">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($leaveType->requires_approval)
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Yes</span>
                                @else
                                    <span class="text-gray-400">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($leaveType->carry_over_allowed)
                                    <span class="text-sm text-gray-900">{{ $leaveType->max_carry_over_days ?? 'Unlimited' }} days</span>
                                @else
                                    <span class="text-gray-400">Not allowed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $leaveType->leave_requests_count }} requests</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($leaveType->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if(auth()->user()->role === 'admin')
                                    <button type="button" onclick="editLeaveType({{ $leaveType->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <form action="{{ route('settings.leave-types.destroy', $leaveType) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">No leave types configured</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<!-- Add Leave Type Modal -->
<div id="add-leave-type-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold mb-4">Add Leave Type</h3>
        <form action="{{ route('settings.leave-types.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="name" required>Name</x-label>
                    <x-input type="text" name="name" id="name" required />
                </div>
                <div>
                    <x-label for="code" required>Code</x-label>
                    <x-input type="text" name="code" id="code" required placeholder="e.g., AL, SL, ML" />
                </div>
            </div>
            <div>
                <x-label for="description">Description</x-label>
                <textarea name="description" id="description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="days_per_year" required>Days Per Year</x-label>
                    <x-input type="number" name="days_per_year" id="days_per_year" required min="0" />
                </div>
                <div>
                    <x-label for="minimum_service_months">Minimum Service (months)</x-label>
                    <x-input type="number" name="minimum_service_months" id="minimum_service_months" min="0" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="max_carry_over_days">Max Carry Over Days</x-label>
                    <x-input type="number" name="max_carry_over_days" id="max_carry_over_days" min="0" />
                </div>
            </div>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" name="is_paid" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Paid Leave</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="requires_approval" checked class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Requires Approval</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="carry_over_allowed" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Carry Over Allowed</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('add-leave-type-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Save Leave Type</x-button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Leave Type Modal -->
<div id="edit-leave-type-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold mb-4">Edit Leave Type</h3>
        <form id="edit-leave-type-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="edit_name" required>Name</x-label>
                    <x-input type="text" name="name" id="edit_name" required />
                </div>
                <div>
                    <x-label for="edit_code" required>Code</x-label>
                    <x-input type="text" name="code" id="edit_code" required />
                </div>
            </div>
            <div>
                <x-label for="edit_description">Description</x-label>
                <textarea name="description" id="edit_description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="edit_days_per_year" required>Days Per Year</x-label>
                    <x-input type="number" name="days_per_year" id="edit_days_per_year" required min="0" />
                </div>
                <div>
                    <x-label for="edit_minimum_service_months">Minimum Service (months)</x-label>
                    <x-input type="number" name="minimum_service_months" id="edit_minimum_service_months" min="0" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="edit_max_carry_over_days">Max Carry Over Days</x-label>
                    <x-input type="number" name="max_carry_over_days" id="edit_max_carry_over_days" min="0" />
                </div>
            </div>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" name="is_paid" id="edit_is_paid" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Paid Leave</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="requires_approval" id="edit_requires_approval" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Requires Approval</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="carry_over_allowed" id="edit_carry_over_allowed" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Carry Over Allowed</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('edit-leave-type-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Update Leave Type</x-button>
            </div>
        </form>
    </div>
</div>

<script>
const leaveTypes = @json($leaveTypes);

function editLeaveType(id) {
    const leaveType = leaveTypes.find(lt => lt.id === id);
    if (!leaveType) return;

    document.getElementById('edit-leave-type-form').action = '/settings/leave-types/' + id;
    document.getElementById('edit_name').value = leaveType.name;
    document.getElementById('edit_code').value = leaveType.code;
    document.getElementById('edit_description').value = leaveType.description || '';
    document.getElementById('edit_days_per_year').value = leaveType.days_per_year;
    document.getElementById('edit_minimum_service_months').value = leaveType.minimum_service_months || '';
    document.getElementById('edit_max_carry_over_days').value = leaveType.max_carry_over_days || '';
    document.getElementById('edit_is_paid').checked = leaveType.is_paid;
    document.getElementById('edit_requires_approval').checked = leaveType.requires_approval;
    document.getElementById('edit_carry_over_allowed').checked = leaveType.carry_over_allowed;
    document.getElementById('edit_is_active').checked = leaveType.is_active;

    document.getElementById('edit-leave-type-modal').classList.remove('hidden');
}
</script>
@endsection
