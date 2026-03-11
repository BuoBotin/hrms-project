@extends('layouts.app')

@section('title', 'Payroll - HRMS')
@section('page-title', 'Payroll Management')

@section('content')
<div class="space-y-6">
    <!-- Header with Export -->
    <div class="flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Payroll Summary</h2>
        @can('viewAny', \App\Models\Payroll::class)
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            <a href="{{ route('payroll.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Create Payroll
            </a>
            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50" style="display: none;">
                <a href="{{ route('payroll.export.excel', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                    📊 Excel (.xlsx)
                </a>
                <a href="{{ route('payroll.export.csv', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-700">
                    📄 CSV (.csv)
                </a>
                <a href="{{ route('payroll.export.pdf', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-700 border-t">
                    📕 PDF (.pdf)
                </a>
            </div>
        </div>
        @endcan
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <x-stat-card title="Total Payroll" value="${{ number_format($summary['total_payroll'], 2) }}" icon="money" color="blue" />
        <x-stat-card title="Employees Paid" :value="$summary['paid']" icon="check" color="green" />
        <x-stat-card title="Pending" :value="$summary['pending']" icon="clock" color="yellow" />
        <x-stat-card title="Total Employees" :value="$summary['total_employees']" icon="users" color="purple" />
    </div>

    <!-- Filters -->
    <x-card>
        <form action="{{ route('payroll.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <x-label for="month">Month</x-label>
                <x-select name="month" id="month" :options="collect(range(1, 12))->mapWithKeys(fn($m) => [$m => \Carbon\Carbon::create()->month($m)->format('F')])" :value="request('month', now()->month)" />
            </div>
            <div>
                <x-label for="year">Year</x-label>
                <x-input type="number" name="year" id="year" :value="request('year', now()->year)" />
            </div>
            <div>
                <x-label for="status">Status</x-label>
                <x-select name="status" id="status" :options="['draft' => 'Draft', 'processed' => 'Processed', 'paid' => 'Paid']" :value="request('status')" placeholder="All Status" />
            </div>
            <div class="flex items-end">
                <x-button type="submit" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Payroll Table -->
    <x-card>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pay Period</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Basic</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Allowances</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deductions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Net Pay</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-semibold">
                                        {{ substr($payroll->employee->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">{{ $payroll->employee->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $payroll->employee->position }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($payroll->pay_period_start)->format('M d') }} - {{ \Carbon\Carbon::parse($payroll->pay_period_end)->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${{ number_format($payroll->basic_salary, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">+${{ number_format($payroll->allowances + $payroll->overtime_pay, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">-${{ number_format($payroll->deductions + $payroll->tax, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($payroll->net_pay, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <x-badge :color="$payroll->status === 'paid' ? 'green' : ($payroll->status === 'processed' ? 'blue' : 'yellow')">
                                    {{ ucfirst($payroll->status) }}
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('payroll.show', $payroll) }}" class="text-blue-600 hover:text-blue-900">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">No payroll records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payrolls->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $payrolls->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
