@extends('layouts.app')

@section('title', 'Create Payroll - HRMS')
@section('page-title', 'Create Payroll')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('payroll.index') }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Payroll Records
        </a>
    </div>

    <x-card>
        <form action="{{ route('payroll.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label for="employee_id" required>Employee</x-label>
                    <x-select name="employee_id" id="employee_id" :options="$employees->pluck('user.name', 'id')" :value="old('employee_id')" required />
                    @error('employee_id')
                        <span class="field-error text-red-500">⚠ {{ $message }}</span>
                    @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-label for="month" required>Month</x-label>
                        <x-select name="month" id="month" :options="[
                            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                        ]" :value="old('month', now()->month)" required />
                    </div>
                    <div>
                        <x-label for="year" required>Year</x-label>
                        <x-input type="number" name="year" id="year" :value="old('year', now()->year)" min="2000" :max="now()->year + 1" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <x-label for="pay_period_start" required>Pay Period Start</x-label>
                    <x-input type="date" name="pay_period_start" id="pay_period_start" :value="old('pay_period_start')" required />
                    @error('pay_period_start')
                        <span class="field-error text-red-500">⚠ {{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <x-label for="pay_period_end" required>Pay Period End</x-label>
                    <x-input type="date" name="pay_period_end" id="pay_period_end" :value="old('pay_period_end')" required />
                    @error('pay_period_end')
                        <span class="field-error text-red-500">⚠ {{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <x-label for="pay_date" required>Pay Date</x-label>
                    <x-input type="date" name="pay_date" id="pay_date" :value="old('pay_date')" required />
                    @error('pay_date')
                        <span class="field-error text-red-500">⚠ {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-900 mb-4">Earnings</h4>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <x-label for="basic_salary" required>Basic Salary ($)</x-label>
                        <x-input type="number" name="basic_salary" id="basic_salary" :value="old('basic_salary')" step="0.01" min="0" required />
                        @error('basic_salary')
                            <span class="field-error text-red-500">⚠ {{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <x-label for="allowances">Allowances ($)</x-label>
                        <x-input type="number" name="allowances" id="allowances" :value="old('allowances', 0)" step="0.01" min="0" />
                    </div>
                    <div>
                        <x-label for="overtime_pay">Overtime Pay ($)</x-label>
                        <x-input type="number" name="overtime_pay" id="overtime_pay" :value="old('overtime_pay', 0)" step="0.01" min="0" />
                    </div>
                </div>
                <div class="mt-4">
                    <x-label for="bonus">Bonus ($)</x-label>
                    <x-input type="number" name="bonus" id="bonus" :value="old('bonus', 0)" step="0.01" min="0" />
                </div>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-900 mb-4">Deductions</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-label for="deductions">Other Deductions ($)</x-label>
                        <x-input type="number" name="deductions" id="deductions" :value="old('deductions', 0)" step="0.01" min="0" />
                    </div>
                    <div>
                        <x-label for="tax">Tax ($)</x-label>
                        <x-input type="number" name="tax" id="tax" :value="old('tax', 0)" step="0.01" min="0" />
                    </div>
                </div>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-900 mb-4">Summary</h4>
                <div class="grid grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-500">Gross Pay</p>
                        <p class="text-lg font-semibold text-blue-600" id="gross_pay">$0.00</p>
                        <p class="text-xs text-gray-400">Basic + Allowances + Overtime + Bonus</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Deductions</p>
                        <p class="text-lg font-semibold text-red-600" id="total_deductions">$0.00</p>
                        <p class="text-xs text-gray-400">Deductions + Tax</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Net Pay</p>
                        <p class="text-lg font-semibold text-green-600" id="net_pay">$0.00</p>
                        <p class="text-xs text-gray-400">Gross Pay - Deductions</p>
                    </div>
                </div>
            </div>

            <div>
                <x-label for="notes">Notes (optional)</x-label>
                <textarea name="notes" id="notes" rows="3" class="w-full rounded-lg border-gray-300">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('payroll.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Create Payroll</x-button>
            </div>
        </form>
    </x-card>
</div>

<script>
function calculatePayroll() {
    const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
    const allowances = parseFloat(document.getElementById('allowances').value) || 0;
    const overtimePay = parseFloat(document.getElementById('overtime_pay').value) || 0;
    const bonus = parseFloat(document.getElementById('bonus').value) || 0;
    const deductions = parseFloat(document.getElementById('deductions').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;

    const grossPay = basicSalary + allowances + overtimePay + bonus;
    const totalDeductions = deductions + tax;
    const netPay = grossPay - totalDeductions;

    document.getElementById('gross_pay').textContent = '$' + grossPay.toFixed(2);
    document.getElementById('total_deductions').textContent = '$' + totalDeductions.toFixed(2);
    document.getElementById('net_pay').textContent = '$' + netPay.toFixed(2);
}

['basic_salary', 'allowances', 'overtime_pay', 'bonus', 'deductions', 'tax'].forEach(id => {
    document.getElementById(id).addEventListener('input', calculatePayroll);
});
</script>
@endsection
