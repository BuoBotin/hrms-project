@extends('layouts.app')

@section('title', 'Payslip Details - HRMS')
@section('page-title', 'Payslip Details')

@section('content')
<div class="max-w-3xl mx-auto">
    <x-card>
        <!-- Payslip Header -->
        <div class="text-center border-b pb-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">{{ \App\Models\Setting::get('company_name', config('app.name')) }}</h2>
            <p class="text-gray-500">Payslip for {{ \Carbon\Carbon::create()->month($payroll->month)->format('F Y') }}</p>
        </div>

        <!-- Employee Info -->
        <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b">
            <div>
                <p class="text-sm text-gray-500">Employee Name</p>
                <p class="font-medium">{{ $payroll->employee->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Employee ID</p>
                <p class="font-medium">{{ $payroll->employee->employee_id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Department</p>
                <p class="font-medium">{{ $payroll->employee->department?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pay Date</p>
                <p class="font-medium">{{ \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') }}</p>
            </div>
        </div>

        <!-- Earnings -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Earnings</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Basic Salary</span>
                    <span class="font-medium">${{ number_format($payroll->basic_salary, 2) }}</span>
                </div>
                @if($payroll->allowances > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Allowances</span>
                        <span class="font-medium text-green-600">+${{ number_format($payroll->allowances, 2) }}</span>
                    </div>
                @endif
                @if($payroll->overtime_pay > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Overtime Pay</span>
                        <span class="font-medium text-green-600">+${{ number_format($payroll->overtime_pay, 2) }}</span>
                    </div>
                @endif
                @if($payroll->bonus > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Bonus</span>
                        <span class="font-medium text-green-600">+${{ number_format($payroll->bonus, 2) }}</span>
                    </div>
                @endif
            </div>
            <div class="flex justify-between mt-3 pt-3 border-t font-semibold">
                <span>Gross Pay</span>
                <span>${{ number_format($payroll->basic_salary + $payroll->allowances + $payroll->overtime_pay + $payroll->bonus, 2) }}</span>
            </div>
        </div>

        <!-- Deductions -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Deductions</h3>
            <div class="space-y-2">
                @if($payroll->tax > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium text-red-600">-${{ number_format($payroll->tax, 2) }}</span>
                    </div>
                @endif
                @if($payroll->deductions > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Other Deductions</span>
                        <span class="font-medium text-red-600">-${{ number_format($payroll->deductions, 2) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Net Pay -->
        <div class="bg-green-50 rounded-lg p-4">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-800">Net Pay</span>
                <span class="text-2xl font-bold text-green-600">${{ number_format($payroll->net_pay, 2) }}</span>
            </div>
        </div>

        @if($payroll->notes)
            <div class="mt-6 pt-6 border-t">
                <p class="text-sm text-gray-500">Notes:</p>
                <p class="text-gray-600">{{ $payroll->notes }}</p>
            </div>
        @endif

        <div class="mt-6 flex justify-end gap-2">
            <a href="{{ route('payroll.my-payslips') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Back</a>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Print</button>
        </div>
    </x-card>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .sidebar, header, nav, button { display: none !important; }
    }
</style>
@endpush
