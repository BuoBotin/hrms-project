@extends('layouts.app')

@section('title', 'Leave Requests - HRMS')
@section('page-title', 'Leave Requests')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div class="flex gap-2">
            <a href="{{ route('leaves.my-requests') }}" class="px-4 py-2 {{ request()->routeIs('leaves.my-requests') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg">My Requests</a>
            @can('viewAny', \App\Models\LeaveRequest::class)
                <a href="{{ route('leaves.index') }}" class="px-4 py-2 {{ request()->routeIs('leaves.index') && !request()->routeIs('leaves.my-requests') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg">All Requests</a>
                <a href="{{ route('leaves.approval') }}" class="px-4 py-2 {{ request()->routeIs('leaves.approval') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }} rounded-lg">
                    Approvals
                    @php $pendingCount = \App\Models\LeaveRequest::pending()->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="ml-1 px-2 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
            @endcan
        </div>
        <a href="{{ route('leaves.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Request Leave
        </a>
    </div>

    @yield('leave-content')
</div>
@endsection
