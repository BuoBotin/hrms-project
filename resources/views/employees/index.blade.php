@extends('layouts.app')

@section('title', 'Employees - HRMS')
@section('page-title', 'Employee Directory')

@section('content')
<div class="space-y-6">
    <!-- Header with Export -->
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Filters</h2>
        @can('viewAny', \App\Models\Employee::class)
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            <a href="{{ route('employees.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Create Employee
            </a>
            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50" style="display: none;">
                <a href="{{ route('employees.export.excel', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                    📊 Excel (.xlsx)
                </a>
                <a href="{{ route('employees.export.csv', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                    📄 CSV (.csv)
                </a>
                <a href="{{ route('employees.export.pdf', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 border-t">
                    📕 PDF (.pdf)
                </a>
            </div>
        </div>
        @endcan
    </div>

    <!-- Filters -->
    <x-card>
        <form action="{{ route('employees.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="search">Search</x-label>
                <x-input 
                    type="text" 
                    name="search" 
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Name, email, or ID"
                    icon="search"
                />
            </div>
            <div>
                <x-label for="department">Department</x-label>
                <x-select name="department" id="department" :options="$departments->pluck('name', 'id')" :value="request('department')" placeholder="All Departments" />
            </div>
            <div>
                <x-label for="status">Status</x-label>
                <x-select name="status" id="status" :options="['active' => 'Active', 'on_leave' => 'On Leave', 'terminated' => 'Terminated', 'resigned' => 'Resigned']" :value="request('status')" placeholder="All Status" />
            </div>
            <div class="flex items-end">
                <x-button type="submit" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Employee Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($employees as $employee)
            <x-card :hover="true">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-semibold">
                            {{ substr($employee->user->name, 0, 1) }}
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $employee->user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $employee->position ?? 'Employee' }}</p>
                        </div>
                    </div>
                    <x-badge :color="$employee->status === 'active' ? 'green' : ($employee->status === 'on_leave' ? 'yellow' : 'red')">
                        {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                    </x-badge>
                </div>
                
                <div class="space-y-2 text-sm text-gray-600 mb-4">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        {{ $employee->user->email }}
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ $employee->department?->name ?? 'No Department' }}
                    </div>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ $employee->manager?->name ?? 'No Manager' }}
                    </div>
                </div>

                <div class="flex gap-2 pt-4 border-t border-gray-200">
                    <a href="{{ route('employees.show', $employee) }}" class="flex-1 text-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 text-sm font-medium">
                        View Profile
                    </a>
                    @can('update', $employee)
                        <a href="{{ route('employees.edit', $employee) }}" class="flex-1 text-center px-4 py-2 bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 text-sm font-medium">
                            Edit
                        </a>
                    @endcan
                </div>
            </x-card>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <p class="mt-2 text-gray-500">No employees found</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($employees->hasPages())
        <div class="flex justify-center">
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
