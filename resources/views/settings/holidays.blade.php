@extends('layouts.app')

@section('title', 'Holidays Settings - HRMS')
@section('page-title', 'Holiday Settings')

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
        <p class="text-gray-600">Manage company holidays</p>
        @if(auth()->user()->role === 'admin')
            <button type="button" onclick="document.getElementById('add-holiday-modal').classList.remove('hidden')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + New Holiday
            </button>
        @endif
    </div>

    <!-- Holidays List -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recurring</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($holidays as $holiday)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $holiday->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($holiday->date)->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($holiday->date)->format('l') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $typeColors = [
                                        'public' => 'bg-blue-100 text-blue-700',
                                        'company' => 'bg-purple-100 text-purple-700',
                                        'optional' => 'bg-gray-100 text-gray-700',
                                    ];
                                @endphp
                                <span class="px-2 py-1 text-xs rounded-full {{ $typeColors[$holiday->type] ?? 'bg-gray-100' }}">
                                    {{ ucfirst($holiday->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-500">{{ Str::limit($holiday->description, 40) ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($holiday->is_recurring)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Yes</span>
                                @else
                                    <span class="text-gray-400">No</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($holiday->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if(auth()->user()->role === 'admin')
                                    <button type="button" onclick="editHoliday({{ $holiday->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <form action="{{ route('settings.holidays.destroy', $holiday) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">No holidays configured</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<!-- Add Holiday Modal -->
<div id="add-holiday-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Add Holiday</h3>
        <form action="{{ route('settings.holidays.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <x-label for="name" required>Holiday Name</x-label>
                <x-input type="text" name="name" id="name" required />
            </div>
            <div>
                <x-label for="date" required>Date</x-label>
                <x-input type="date" name="date" id="date" required />
            </div>
            <div>
                <x-label for="type" required>Type</x-label>
                <x-select name="type" id="type" :options="[
                    'public' => 'Public Holiday',
                    'company' => 'Company Holiday',
                    'optional' => 'Optional Holiday'
                ]" required />
            </div>
            <div>
                <x-label for="description">Description</x-label>
                <textarea name="description" id="description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_recurring" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Recurring (every year)</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('add-holiday-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Add Holiday</x-button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Holiday Modal -->
<div id="edit-holiday-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Edit Holiday</h3>
        <form id="edit-holiday-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-label for="edit_name" required>Holiday Name</x-label>
                <x-input type="text" name="name" id="edit_name" required />
            </div>
            <div>
                <x-label for="edit_date" required>Date</x-label>
                <x-input type="date" name="date" id="edit_date" required />
            </div>
            <div>
                <x-label for="edit_type" required>Type</x-label>
                <x-select name="type" id="edit_type" :options="[
                    'public' => 'Public Holiday',
                    'company' => 'Company Holiday',
                    'optional' => 'Optional Holiday'
                ]" required />
            </div>
            <div>
                <x-label for="edit_description">Description</x-label>
                <textarea name="description" id="edit_description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_recurring" id="edit_is_recurring" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Recurring (every year)</span>
                </label>
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('edit-holiday-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Update Holiday</x-button>
            </div>
        </form>
    </div>
</div>

<script>
const holidays = @json($holidays);

function editHoliday(id) {
    const holiday = holidays.find(h => h.id === id);
    if (!holiday) return;

    document.getElementById('edit-holiday-form').action = '/settings/holidays/' + id;
    document.getElementById('edit_name').value = holiday.name;
    document.getElementById('edit_date').value = holiday.date;
    document.getElementById('edit_type').value = holiday.type;
    document.getElementById('edit_description').value = holiday.description || '';
    document.getElementById('edit_is_recurring').checked = holiday.is_recurring;
    document.getElementById('edit_is_active').checked = holiday.is_active;

    document.getElementById('edit-holiday-modal').classList.remove('hidden');
}
</script>
@endsection
