@extends('layouts.app')

@section('title', 'Create Employee - HRMS')
@section('page-title', 'Create New Employee')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('employees.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Employees
        </a>
    </div>
    <x-alert />

    <x-card>
        <form action="{{ route('employees.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Personal Information Section -->
            <div class="border-b pb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-label for="name" required>Full Name</x-label>
                        <x-input type="text" name="name" id="name" :value="old('name')" required />
                        @error('name')
                            <span class="field-error text-red-500">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <x-label for="email" required>Email</x-label>
                        <x-input type="email" name="email" id="email" :value="old('email')" required />
                        @error('email')
                            <span class="field-error text-red-500">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <x-label for="password" required>Password</x-label>
                        <x-input type="password" name="password" id="password" required />
                        @error('password')
                            <span class="field-error text-red-500">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <x-label for="password_confirmation" required>Confirm Password</x-label>
                        <x-input type="password" name="password_confirmation" id="password_confirmation" required />
                        @error('password_confirmation')
                            <span class="field-error text-red-500">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <x-label for="phone">Phone</x-label>
                        <x-input type="text" name="phone" id="phone" :value="old('phone')" />
                    </div>
                    <div>
                        <x-label for="date_of_birth">Date of Birth</x-label>
                        <x-input type="date" name="date_of_birth" id="date_of_birth" :value="old('date_of_birth')" />
                    </div>
                    <div class="md:col-span-2">
                        <x-label for="address">Address</x-label>
                        <textarea name="address" id="address" rows="2" class="w-full rounded-lg border-gray-300">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Job Information Section -->
            <div class="border-b pb-4">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Job Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-label for="department_id">Department</x-label>
                        <x-select name="department_id" id="department_id" :options="$departments->pluck('name', 'id')" :value="old('department_id')" placeholder="Select department" />
                    </div>
                    <div>
                        <x-label for="position">Position</x-label>
                        <x-input type="text" name="position" id="position" :value="old('position')" />
                    </div>
                    <div>
                        <x-label for="employment_type">Employment Type</x-label>
                        <x-select name="employment_type" id="employment_type" :options="[
                            'full_time' => 'Full Time',
                            'part_time' => 'Part Time',
                            'contract' => 'Contract',
                            'internship' => 'Internship'
                        ]" :value="old('employment_type', 'full_time')" />
                    </div>
                    <div>
                        <x-label for="hire_date">Hire Date</x-label>
                        <x-input type="date" name="hire_date" id="hire_date" :value="old('hire_date')" />
                    </div>
                    <div>
                        <x-label for="salary">Salary</x-label>
                        <x-input type="number" name="salary" id="salary" :value="old('salary')" step="0.01" min="0" />
                    </div>
                    <div>
                        <x-label for="manager_id">Manager</x-label>
                        <x-select name="manager_id" id="manager_id" :options="$managers->pluck('name', 'id')" :value="old('manager_id')" placeholder="Select manager" />
                    </div>
                    <div>
                        <x-label for="office_location">Office Location</x-label>
                        <x-input type="text" name="office_location" id="office_location" :value="old('office_location')" />
                    </div>
                </div>
            </div>

            <!-- Emergency Contact Section -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Emergency Contact</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-1">
                        <x-label for="emergency_contact_name">Contact Name</x-label>
                        <x-input type="text" name="emergency_contact_name" id="emergency_contact_name" :value="old('emergency_contact_name')" />
                    </div>
                    <div class="md:col-span-1">
                        <x-label for="emergency_contact_phone">Contact Phone</x-label>
                        <x-input type="text" name="emergency_contact_phone" id="emergency_contact_phone" :value="old('emergency_contact_phone')" />
                    </div>
                    <div class="md:col-span-1">
                        <x-label for="emergency_contact_relationship">Relationship</x-label>
                        <x-input type="text" name="emergency_contact_relationship" id="emergency_contact_relationship" :value="old('emergency_contact_relationship')" />
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('employees.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Create Employee</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
