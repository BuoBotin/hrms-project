@extends('layouts.app')

@section('title', 'Departments Settings - HRMS')
@section('page-title', 'Department Settings')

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
        <p class="text-gray-600">Manage company departments</p>
        @if(auth()->user()->role === 'admin')
            <button type="button" onclick="document.getElementById('add-department-modal').classList.remove('hidden')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + New Department
            </button>
        @endif
    </div>

    <!-- Departments List -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Manager</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employees</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($departments as $department)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $department->name }}</div>
                                    @if($department->description)
                                        <div class="text-xs text-gray-500">{{ Str::limit($department->description, 40) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $department->code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($department->manager)
                                    <div class="text-sm text-gray-900">{{ $department->manager->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $department->manager->email }}</div>
                                @else
                                    <span class="text-gray-400">No manager</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $department->location ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $department->employees_count }} employees</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($department->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if(auth()->user()->role === 'admin')
                                    <button type="button" onclick="editDepartment({{ $department->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <form action="{{ route('settings.departments.destroy', $department) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure? This cannot be undone if department has employees.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">No departments configured</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

<!-- Add Department Modal -->
<div id="add-department-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Add Department</h3>
        <form action="{{ route('settings.departments.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <x-label for="name" required>Department Name</x-label>
                <x-input type="text" name="name" id="name" required />
            </div>
            <div>
                <x-label for="code" required>Code</x-label>
                <x-input type="text" name="code" id="code" required placeholder="e.g., ENG, HR, FIN" />
            </div>
            <div>
                <x-label for="description">Description</x-label>
                <textarea name="description" id="description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div>
                <x-label for="manager_id">Department Manager</x-label>
                <x-select name="manager_id" id="manager_id" :options="$managers->pluck('name', 'id')" placeholder="Select manager" />
            </div>
            <div>
                <x-label for="location">Location</x-label>
                <x-input type="text" name="location" id="location" placeholder="e.g., New York Office" />
            </div>
            <div>
                <x-label for="budget">Budget (optional)</x-label>
                <x-input type="text" name="budget" id="budget" placeholder="e.g., $500,000/year" />
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('add-department-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Add Department</x-button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Department Modal -->
<div id="edit-department-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Edit Department</h3>
        <form id="edit-department-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-label for="edit_name" required>Department Name</x-label>
                <x-input type="text" name="name" id="edit_name" required />
            </div>
            <div>
                <x-label for="edit_code" required>Code</x-label>
                <x-input type="text" name="code" id="edit_code" required />
            </div>
            <div>
                <x-label for="edit_description">Description</x-label>
                <textarea name="description" id="edit_description" rows="2" class="w-full rounded-lg border-gray-300"></textarea>
            </div>
            <div>
                <x-label for="edit_manager_id">Department Manager</x-label>
                <x-select name="manager_id" id="edit_manager_id" :options="$managers->pluck('name', 'id')" placeholder="Select manager" />
            </div>
            <div>
                <x-label for="edit_location">Location</x-label>
                <x-input type="text" name="location" id="edit_location" />
            </div>
            <div>
                <x-label for="edit_budget">Budget (optional)</x-label>
                <x-input type="text" name="budget" id="edit_budget" />
            </div>
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active" class="rounded border-gray-300">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="document.getElementById('edit-department-modal').classList.add('hidden')"
                        class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                <x-button type="submit">Update Department</x-button>
            </div>
        </form>
    </div>
</div>

<script>
const departments = @json($departments);

function editDepartment(id) {
    const dept = departments.find(d => d.id === id);
    if (!dept) return;

    document.getElementById('edit-department-form').action = '/settings/departments/' + id;
    document.getElementById('edit_name').value = dept.name;
    document.getElementById('edit_code').value = dept.code;
    document.getElementById('edit_description').value = dept.description || '';
    document.getElementById('edit_manager_id').value = dept.manager_id || '';
    document.getElementById('edit_location').value = dept.location || '';
    document.getElementById('edit_budget').value = dept.budget || '';
    document.getElementById('edit_is_active').checked = dept.is_active;

    document.getElementById('edit-department-modal').classList.remove('hidden');
}
</script>
@endsection
