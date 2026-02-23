@extends('layouts.app')

@section('title', 'Performance Appraisals')
@section('page-title', 'Performance Appraisals')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Performance Appraisals</h2>
            <p class="text-sm text-gray-500">Review and track employee performance</p>
        </div>
        @can('create', \App\Models\Appraisal::class)
        <a href="{{ route('performance.appraisals.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + New Appraisal
        </a>
        @endcan
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card title="Total Appraisals" :value="$appraisals->count()" icon="document" color="blue" />
        <x-stat-card title="Draft" :value="$appraisals->where('status', 'draft')->count()" icon="clock" color="gray" />
        <x-stat-card title="Submitted" :value="$appraisals->where('status', 'submitted')->count()" icon="document" color="yellow" />
        <x-stat-card title="Completed" :value="$appraisals->where('status', 'completed')->count()" icon="check" color="green" />
    </div>

    <!-- Appraisals List -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Review Period</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reviewer</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($appraisals as $appraisal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $appraisal->employee->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $appraisal->employee->position }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $appraisal->type_label }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $appraisal->review_period_start }}</div>
                                <div class="text-xs text-gray-500">to {{ $appraisal->review_period_end }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($appraisal->overall_rating)
                                    <span class="text-lg font-bold {{ $appraisal->overall_rating >= 4 ? 'text-green-600' : ($appraisal->overall_rating >= 3 ? 'text-blue-600' : 'text-yellow-600') }}">
                                        {{ number_format($appraisal->overall_rating, 2) }}
                                    </span>
                                    <span class="text-xs text-gray-500">/5.00</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$appraisal->status_color">
                                    {{ ucfirst($appraisal->status) }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $appraisal->reviewer->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('performance.appraisals.show', $appraisal) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                @can('update', $appraisal)
                                    @if($appraisal->status === 'draft')
                                        <a href="{{ route('performance.appraisals.edit', $appraisal) }}" class="text-gray-600 hover:text-gray-900 ml-3">Edit</a>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                No appraisals found. Create the first appraisal to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($appraisals->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $appraisals->links() }}
        </div>
        @endif
    </x-card>
</div>
@endsection
