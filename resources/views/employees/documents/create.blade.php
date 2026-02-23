@extends('layouts.app')

@section('title', 'Upload Document')
@section('page-title', 'Upload Document')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card>
        <form action="{{ route('employees.documents.store', $employee) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <x-label for="name" required>Document Name</x-label>
                <x-input type="text" name="name" id="name" :value="old('name')" required placeholder="e.g., Employment Contract" />
            </div>

            <div>
                <x-label for="type" required>Document Type</x-label>
                <x-select name="type" id="type" :options="[
                    'resume' => 'Resume/CV',
                    'contract' => 'Employment Contract',
                    'id_proof' => 'ID Proof',
                    'certificate' => 'Certificate',
                    'policy' => 'Policy Document',
                    'performance_review' => 'Performance Review',
                    'other' => 'Other'
                ]" :value="old('type')" required placeholder="Select type" />
            </div>

            <div>
                <x-label for="file" required>File</x-label>
                <input type="file" name="file" id="file" required class="w-full rounded-lg border-gray-300" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                <p class="mt-1 text-sm text-gray-500">PDF, DOC, DOCX, JPG, PNG (max 10MB)</p>
            </div>

            <div>
                <x-label for="description">Description (Optional)</x-label>
                <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-gray-300" placeholder="Brief description of the document">{{ old('description') }}</textarea>
            </div>

            <div>
                <x-label for="expiry_date">Expiry Date (Optional)</x-label>
                <x-input type="date" name="expiry_date" id="expiry_date" :value="old('expiry_date')" />
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_confidential" id="is_confidential" value="1" {{ old('is_confidential') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_confidential" class="ml-2 text-sm text-gray-700">Confidential Document</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('employees.show', $employee) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Upload Document</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
