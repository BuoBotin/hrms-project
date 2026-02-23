@extends('layouts.app')

@section('title', 'Employee Documents - HRMS')
@section('page-title', $employee->user->name . '\'s Documents')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Employee Profile
        </a>
        @can('create', [App\Models\EmployeeDocument::class, $employee])
            <a href="{{ route('employees.documents.create', $employee) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Upload Document
            </a>
        @endcan
    </div>

    <!-- Documents List -->
    <x-card>
        @if($documents->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uploaded</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($documents as $document)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $document->name }}</div>
                                        @if($document->description)
                                            <div class="text-sm text-gray-500">{{ Str::limit($document->description, 50) }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $typeColors = [
                                            'resume' => 'bg-blue-100 text-blue-700',
                                            'contract' => 'bg-purple-100 text-purple-700',
                                            'id_proof' => 'bg-green-100 text-green-700',
                                            'certificate' => 'bg-yellow-100 text-yellow-700',
                                            'policy' => 'bg-gray-100 text-gray-700',
                                            'performance_review' => 'bg-indigo-100 text-indigo-700',
                                            'other' => 'bg-gray-100 text-gray-700',
                                        ];
                                        $typeLabels = [
                                            'resume' => 'Resume',
                                            'contract' => 'Contract',
                                            'id_proof' => 'ID Proof',
                                            'certificate' => 'Certificate',
                                            'policy' => 'Policy',
                                            'performance_review' => 'Performance Review',
                                            'other' => 'Other',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 text-xs rounded-full {{ $typeColors[$document->type] ?? 'bg-gray-100' }}">
                                        {{ $typeLabels[$document->type] ?? ucfirst($document->type) }}
                                    </span>
                                    @if($document->is_confidential)
                                        <span class="ml-2 px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Confidential</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $document->created_at->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">by {{ $document->uploadedBy?->name ?? 'System' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @php
                                        $size = $document->file_size;
                                        $units = ['B', 'KB', 'MB', 'GB'];
                                        $unitIndex = 0;
                                        while ($size >= 1024 && $unitIndex < count($units) - 1) {
                                            $size /= 1024;
                                            $unitIndex++;
                                        }
                                    @endphp
                                    {{ number_format($size, 1) }} {{ $units[$unitIndex] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('employees.documents.show', [$employee, $document]) }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-900 mr-3">
                                        View
                                    </a>
                                    @can('delete', [$document, $employee])
                                        <form action="{{ route('employees.documents.destroy', [$employee, $document]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Delete this document?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No documents</h3>
                <p class="mt-1 text-sm text-gray-500">This employee has no documents uploaded yet.</p>
                @can('create', [App\Models\EmployeeDocument::class, $employee])
                    <div class="mt-6">
                        <a href="{{ route('employees.documents.create', $employee) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Upload Document
                        </a>
                    </div>
                @endcan
            </div>
        @endif
    </x-card>
</div>
@endsection
