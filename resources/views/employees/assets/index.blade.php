@extends('layouts.app')

@section('title', 'Employee Assets - HRMS')
@section('page-title', $employee->user->name . '\'s Assets')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div class="flex items-center justify-between">
        <a href="{{ route('employees.show', $employee) }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Employee Profile
        </a>
        @can('create', [App\Models\EmployeeAsset::class, $employee])
            <a href="{{ route('employees.assets.create', $employee) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Assign Asset
            </a>
        @endcan
    </div>

    <!-- Assets List -->
    <x-card>
        @if($assets->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tag/Serial</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($assets as $asset)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $asset->asset_name }}</div>
                                        @if($asset->brand || $asset->model)
                                            <div class="text-sm text-gray-500">{{ $asset->brand }} {{ $asset->model }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $asset->asset_tag }}</div>
                                    @if($asset->serial_number)
                                        <div class="text-xs text-gray-500">{{ $asset->serial_number }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->category)
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">{{ $asset->category }}</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($asset->assigned_date)->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($asset->expected_return_date)
                                        {{ \Carbon\Carbon::parse($asset->expected_return_date)->format('M d, Y') }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asset->returned)
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Returned</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">In Use</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if(!$asset->returned && auth()->user()->can('update', [$asset, $employee]))
                                        <form action="{{ route('employees.assets.return', [$employee, $asset]) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-900 mr-3"
                                                    onclick="return confirm('Mark this asset as returned?')">
                                                Return
                                            </button>
                                        </form>
                                    @endif
                                    @can('delete', [$asset, $employee])
                                        <form action="{{ route('employees.assets.destroy', [$employee, $asset]) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Delete this asset record?')">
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No assets assigned</h3>
                <p class="mt-1 text-sm text-gray-500">This employee has no assets assigned yet.</p>
                @can('create', [App\Models\EmployeeAsset::class, $employee])
                    <div class="mt-6">
                        <a href="{{ route('employees.assets.create', $employee) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Assign Asset
                        </a>
                    </div>
                @endcan
            </div>
        @endif
    </x-card>
</div>
@endsection
