<table>
    <thead>
        <tr>
            <th>Employee</th>
            <th>Pay Period</th>
            <th>Pay Date</th>
            <th>Basic Salary</th>
            <th>Allowances</th>
            <th>Overtime</th>
            <th>Bonus</th>
            <th>Deductions</th>
            <th>Tax</th>
            <th>Net Pay</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payrolls as $payroll)
        <tr>
            <td>{{ $payroll->employee->user->name }}</td>
            <td>{{ \Carbon\Carbon::parse($payroll->pay_period_start)->format('M d') }} - {{ \Carbon\Carbon::parse($payroll->pay_period_end)->format('M d, Y') }}</td>
            <td>{{ $payroll->pay_date->format('M d, Y') }}</td>
            <td>${{ number_format($payroll->basic_salary, 2) }}</td>
            <td>${{ number_format($payroll->allowances, 2) }}</td>
            <td>${{ number_format($payroll->overtime_pay, 2) }}</td>
            <td>${{ number_format($payroll->bonus, 2) }}</td>
            <td>${{ number_format($payroll->deductions, 2) }}</td>
            <td>${{ number_format($payroll->tax, 2) }}</td>
            <td>${{ number_format($payroll->net_pay, 2) }}</td>
            <td>{{ ucfirst($payroll->status) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold;">Totals:</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('basic_salary'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('allowances'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('overtime_pay'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('bonus'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('deductions'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('tax'), 2) }}</td>
            <td style="font-weight: bold;">${{ number_format($payrolls->sum('net_pay'), 2) }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>
