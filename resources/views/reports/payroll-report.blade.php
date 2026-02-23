@extends('layouts.app')

@section('title', 'Payroll Report - Reports')
@section('page-title', 'Payroll Report')

@section('content')
<div class="space-y-6">
    <!-- Back Link -->
    <div>
        <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Reports
        </a>
    </div>

    <!-- Report Content -->
    <x-card>
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Payroll Report</h2>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::create()->month($month)->year($year)->format('F Y') }}
                </p>
            </div>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Print Report
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employee</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Basic Salary</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Allowances</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deductions</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Net Pay</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $payroll->employee->user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">${{ number_format($payroll->basic_salary, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">${{ number_format($payroll->allowances + $payroll->overtime_pay + $payroll->bonus, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-red-600">${{ number_format($payroll->deductions + $payroll->tax, 2) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-green-600">${{ number_format($payroll->net_pay, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $payroll->status === 'paid' ? 'bg-green-100 text-green-700' : ($payroll->status === 'processed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst($payroll->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">No payroll records found</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-700">Totals</td>
                        <td class="px-4 py-3 text-sm text-gray-900">${{ number_format($payrolls->sum('basic_salary'), 2) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">${{ number_format($payrolls->sum('allowances') + $payrolls->sum('overtime_pay') + $payrolls->sum('bonus'), 2) }}</td>
                        <td class="px-4 py-3 text-sm text-red-600">${{ number_format($payrolls->sum('deductions') + $payrolls->sum('tax'), 2) }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-green-600">${{ number_format($payrolls->sum('net_pay'), 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
</div>
@endsection
