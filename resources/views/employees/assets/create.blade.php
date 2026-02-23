@extends('layouts.app')

@section('title', 'Assign Asset')
@section('page-title', 'Assign Asset')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card>
        <form action="{{ route('employees.assets.store', $employee) }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <x-label for="asset_name" required>Asset Name</x-label>
                <x-input type="text" name="asset_name" id="asset_name" :value="old('asset_name')" required placeholder="e.g., MacBook Pro 16-inch" />
            </div>

            <div>
                <x-label for="asset_tag" required>Asset Tag</x-label>
                <x-input type="text" name="asset_tag" id="asset_tag" :value="old('asset_tag')" required placeholder="e.g., AST-2024-001" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="brand">Brand</x-label>
                    <x-input type="text" name="brand" id="brand" :value="old('brand')" placeholder="e.g., Apple" />
                </div>
                <div>
                    <x-label for="model">Model</x-label>
                    <x-input type="text" name="model" id="model" :value="old('model')" placeholder="e.g., M3 Max" />
                </div>
            </div>

            <div>
                <x-label for="serial_number">Serial Number</x-label>
                <x-input type="text" name="serial_number" id="serial_number" :value="old('serial_number')" />
            </div>

            <div>
                <x-label for="assigned_date" required>Assigned Date</x-label>
                <x-input type="date" name="assigned_date" id="assigned_date" :value="old('assigned_date', today()->toDateString())" required />
            </div>

            <div>
                <x-label for="expected_return_date">Expected Return Date</x-label>
                <x-input type="date" name="expected_return_date" id="expected_return_date" :value="old('expected_return_date')" />
            </div>

            <div>
                <x-label for="value">Asset Value ($)</x-label>
                <x-input type="number" name="value" id="value" :value="old('value')" step="0.01" min="0" />
            </div>

            <div>
                <x-label for="condition_notes">Condition Notes</x-label>
                <textarea name="condition_notes" id="condition_notes" rows="3" class="w-full rounded-lg border-gray-300">{{ old('condition_notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('employees.show', $employee) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Assign Asset</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
