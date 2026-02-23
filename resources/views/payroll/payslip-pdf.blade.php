<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payroll->employee->user->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1a1a1a;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1a1a1a;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-cell {
            display: table-cell;
            padding: 8px 0;
            width: 50%;
        }
        .label {
            color: #666;
            font-size: 12px;
        }
        .value {
            font-weight: bold;
            color: #1a1a1a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #1a1a1a;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .net-pay {
            font-size: 18px;
            color: #2e7d32;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .stamp {
            margin-top: 30px;
            text-align: right;
        }
        .stamp-box {
            display: inline-block;
            border: 2px solid #2e7d32;
            color: #2e7d32;
            padding: 10px 20px;
            font-weight: bold;
            transform: rotate(-5deg);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ \App\Models\Setting::get('company_name', config('app.name')) }}</h1>
        <p>{{ \App\Models\Setting::get('company_address', '') }}</p>
        <p>{{ \App\Models\Setting::get('company_phone', '') }} | {{ \App\Models\Setting::get('company_email', '') }}</p>
    </div>

    <!-- Title -->
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="margin: 0; color: #1a1a1a;">Payslip</h2>
        <p style="color: #666; margin: 5px 0;">{{ \Carbon\Carbon::create()->month($payroll->month)->year($payroll->year)->format('F Y') }}</p>
    </div>

    <!-- Employee Information -->
    <div class="section">
        <div class="section-title">Employee Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell">
                    <div class="label">Employee Name</div>
                    <div class="value">{{ $payroll->employee->user->name }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Employee ID</div>
                    <div class="value">{{ $payroll->employee->employee_id }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-cell">
                    <div class="label">Department</div>
                    <div class="value">{{ $payroll->employee->department?->name ?? '-' }}</div>
                </div>
                <div class="info-cell">
                    <div class="label">Position</div>
                    <div class="value">{{ $payroll->employee->position ?? '-' }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-cell">
                    <div class="label">Pay Period</div>
                    <div class="value">
                        {{ \Carbon\Carbon::parse($payroll->pay_period_start)->format('M d, Y') }} -
                        {{ \Carbon\Carbon::parse($payroll->pay_period_end)->format('M d, Y') }}
                    </div>
                </div>
                <div class="info-cell">
                    <div class="label">Pay Date</div>
                    <div class="value">{{ \Carbon\Carbon::parse($payroll->pay_date)->format('M d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings -->
    <div class="section">
        <div class="section-title">Earnings</div>
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td class="text-right">${{ number_format($payroll->basic_salary, 2) }}</td>
                </tr>
                @if($payroll->allowances > 0)
                <tr>
                    <td>Allowances</td>
                    <td class="text-right">${{ number_format($payroll->allowances, 2) }}</td>
                </tr>
                @endif
                @if($payroll->overtime_pay > 0)
                <tr>
                    <td>Overtime Pay</td>
                    <td class="text-right">${{ number_format($payroll->overtime_pay, 2) }}</td>
                </tr>
                @endif
                @if($payroll->bonus > 0)
                <tr>
                    <td>Bonus</td>
                    <td class="text-right">${{ number_format($payroll->bonus, 2) }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>Gross Pay</td>
                    <td class="text-right">${{ number_format($payroll->basic_salary + $payroll->allowances + $payroll->overtime_pay + $payroll->bonus, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Deductions -->
    <div class="section">
        <div class="section-title">Deductions</div>
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @if($payroll->deductions > 0)
                <tr>
                    <td>Other Deductions</td>
                    <td class="text-right">${{ number_format($payroll->deductions, 2) }}</td>
                </tr>
                @endif
                @if($payroll->tax > 0)
                <tr>
                    <td>Tax</td>
                    <td class="text-right">${{ number_format($payroll->tax, 2) }}</td>
                </tr>
                @endif
                @if($payroll->deductions == 0 && $payroll->tax == 0)
                <tr>
                    <td colspan="2" style="text-align: center; color: #999;">No deductions</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>Total Deductions</td>
                    <td class="text-right">${{ number_format($payroll->deductions + $payroll->tax, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Net Pay -->
    <div class="section">
        <div class="section-title">Net Pay</div>
        <table>
            <tr class="net-pay">
                <td style="font-size: 16px;">Net Pay</td>
                <td class="text-right" style="font-size: 20px;">${{ number_format($payroll->net_pay, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Notes -->
    @if($payroll->notes)
    <div class="section">
        <div class="section-title">Notes</div>
        <p style="color: #666;">{{ $payroll->notes }}</p>
    </div>
    @endif

    <!-- Status Stamp -->
    @if($payroll->status === 'paid')
    <div class="stamp">
        <div class="stamp-box">PAID</div>
    </div>
    @elseif($payroll->status === 'processed')
    <div class="stamp">
        <div class="stamp-box" style="border-color: #f57c00; color: #f57c00;">PROCESSED</div>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>This is a computer-generated payslip. No signature required.</p>
        <p>Generated on {{ $payroll->created_at->format('M d, Y h:i A') }}</p>
    </div>
</body>
</html>
