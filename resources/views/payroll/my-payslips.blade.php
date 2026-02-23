@extends('layouts.app')

@section('title', 'My Payslips - HRMS')
@section('page-title', 'My Payslips')

@section('content')
<div class="space-y-6">
    @forelse($payrolls as $payroll)
        <x-card>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">{{ \Carbon\Carbon::create()->month($payroll->month)->format('F Y') }}</h3>
                    <p class="text-sm text-gray-500">Pay Period: {{ \Carbon\Carbon::parse($payroll->pay_period_start)->format('M d') }} - {{ \Carbon\Carbon::parse($payroll->pay_period_end)->format('M d, Y') }}</p>
                </div>
                <x-badge :color="$payroll->status === 'paid' ? 'green' : 'yellow'">
                    {{ ucfirst($payroll->status) }}
                </x-badge>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Basic Salary</p>
                    <p class="font-medium">${{ number_format($payroll->basic_salary, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Allowances</p>
                    <p class="font-medium text-green-600">+${{ number_format($payroll->allowances, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Deductions</p>
                    <p class="font-medium text-red-600">-${{ number_format($payroll->deductions, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Net Pay</p>
                    <p class="font-bold text-lg">${{ number_format($payroll->net_pay, 2) }}</p>
                </div>
            </div>
            
            <div class="flex justify-end">
                <a href="{{ route('payroll.show', $payroll) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    View Details
                </a>
            </div>
        </x-card>
    @empty
        <x-card>
            <p class="text-gray-500 text-center py-8">No payslips available</p>
        </x-card>
    @endforelse

    @if($payrolls->hasPages())
        <div class="flex justify-center">
            {{ $payrolls->links() }}
        </div>
    @endif
</div>
@endsection
