@extends('layouts.app')

@section('title', $employee->user->name . ' - Profile')
@section('page-title', $employee->user->name)

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'personal' }">
    <!-- Profile Header -->
    <x-card>
        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold flex-shrink-0">
                {{ substr($employee->user->name, 0, 1) }}
            </div>
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-800">{{ $employee->user->name }}</h2>
                <p class="text-gray-600">{{ $employee->position ?? 'Employee' }} - {{ $employee->department?->name ?? 'No Department' }}</p>
                <p class="text-sm text-gray-500">Employee ID: {{ $employee->employee_id }}</p>
            </div>
            <div class="flex gap-2">
                <x-badge :color="$employee->status === 'active' ? 'green' : 'yellow'">
                    {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                </x-badge>
            </div>
        </div>
    </x-card>

    <!-- Tabs Navigation -->
    <div class="border-b border-gray-200">
        <nav class="flex -mb-px overflow-x-auto">
            <button @click="activeTab = 'personal'" 
                    :class="activeTab === 'personal' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Personal Info
            </button>
            <button @click="activeTab = 'job'" 
                    :class="activeTab === 'job' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Job Details
            </button>
            <button @click="activeTab = 'documents'" 
                    :class="activeTab === 'documents' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Documents
            </button>
            <button @click="activeTab = 'assets'" 
                    :class="activeTab === 'assets' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Assets
            </button>
            <button @click="activeTab = 'emergency'" 
                    :class="activeTab === 'emergency' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Emergency Contacts
            </button>
            @can('viewAny', [\App\Models\SalaryHistory::class, $employee])
            <button @click="activeTab = 'salary'" 
                    :class="activeTab === 'salary' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Salary History
            </button>
            @endcan
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="space-y-6">
        <!-- Personal Info Tab -->
        <div x-show="activeTab === 'personal'" class="space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Personal Information</h3>
                </x-slot>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Full Name</p>
                        <p class="font-medium">{{ $employee->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium">{{ $employee->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium">{{ $employee->user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date of Birth</p>
                        <p class="font-medium">{{ $employee->user->date_of_birth ? \Carbon\Carbon::parse($employee->user->date_of_birth)->format('M d, Y') : '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Address</p>
                        <p class="font-medium">{{ $employee->user->address ?? '-' }}</p>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Job Details Tab -->
        <div x-show="activeTab === 'job'" class="space-y-6">
            <x-card>
                <x-slot name="header">
                    <h3 class="text-lg font-semibold text-gray-800">Employment Information</h3>
                </x-slot>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Department</p>
                        <p class="font-medium">{{ $employee->department?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Position</p>
                        <p class="font-medium">{{ $employee->position ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Manager</p>
                        <p class="font-medium">{{ $employee->manager?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Hire Date</p>
                        <p class="font-medium">{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('M d, Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Employment Type</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $employee->employment_type)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Office Location</p>
                        <p class="font-medium">{{ $employee->office_location ?? '-' }}</p>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Documents Tab -->
        <div x-show="activeTab === 'documents'" class="space-y-6">
            @can('create', [\App\Models\EmployeeDocument::class, $employee])
            <div class="flex justify-end">
                <a href="{{ route('employees.documents.create', $employee) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    + Upload Document
                </a>
            </div>
            @endcan

            <x-card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Uploaded</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employee->documents as $document)
                                <tr>
                                    <td class="px-6 py-4">{{ $document->name }}</td>
                                    <td class="px-6 py-4">
                                        <x-badge color="blue">{{ ucfirst(str_replace('_', ' ', $document->type)) }}</x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $document->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('employees.documents.show', [$employee, $document]) }}" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                        @can('delete', [$document, $employee])
                                        <form action="{{ route('employees.documents.destroy', [$employee, $document]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this document?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">No documents uploaded</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Assets Tab -->
        <div x-show="activeTab === 'assets'" class="space-y-6">
            @can('create', [\App\Models\EmployeeAsset::class, $employee])
            <div class="flex justify-end">
                <a href="{{ route('employees.assets.create', $employee) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    + Assign Asset
                </a>
            </div>
            @endcan

            <x-card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Asset</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tag</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employee->assets as $asset)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-medium">{{ $asset->asset_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $asset->brand }} {{ $asset->model }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-mono text-sm">{{ $asset->asset_tag }}</td>
                                    <td class="px-6 py-4 text-sm">{{ $asset->assigned_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4">
                                        <x-badge :color="$asset->status === 'assigned' ? 'green' : 'gray'">
                                            {{ ucfirst($asset->status) }}
                                        </x-badge>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($asset->isAssigned() && auth()->user()->role !== 'employee')
                                        <form action="{{ route('employees.assets.return', [$employee, $asset]) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-900 mr-3">Return</button>
                                        </form>
                                        @endif
                                        @can('delete', [$asset, $employee])
                                        <form action="{{ route('employees.assets.destroy', [$employee, $asset]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this asset record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No assets assigned</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        <!-- Emergency Contacts Tab -->
        <div x-show="activeTab === 'emergency'" class="space-y-6">
            <x-card>
                <div class="space-y-4">
                    @forelse($employee->emergencyContacts as $contact)
                        <div class="flex items-start justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <h4 class="font-semibold text-gray-800">{{ $contact->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $contact->relationship }}</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    {{ $contact->phone }}
                                </p>
                                @if($contact->email)
                                <p class="text-sm text-gray-500">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $contact->email }}
                                </p>
                                @endif
                            </div>
                            @if($contact->is_primary)
                            <x-badge color="green">Primary</x-badge>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No emergency contacts added</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <!-- Salary History Tab -->
        @can('viewAny', [\App\Models\SalaryHistory::class, $employee])
        <div x-show="activeTab === 'salary'" class="space-y-6">
            <x-card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Effective Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Salary</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($employee->salaryHistories->sortByDesc('effective_date') as $history)
                                <tr>
                                    <td class="px-6 py-4">{{ $history->effective_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 font-semibold text-green-600">${{ number_format($history->salary, 2) }}</td>
                                    <td class="px-6 py-4">
                                        <x-badge color="blue">{{ $history->reason_label }}</x-badge>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $history->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">No salary history available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
        @endcan
    </div>
</div>
@endsection
