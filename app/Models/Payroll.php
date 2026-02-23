<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'payroll_number',
        'month',
        'year',
        'pay_period_start',
        'pay_period_end',
        'pay_date',
        'basic_salary',
        'allowances',
        'allowance_breakdown',
        'overtime_pay',
        'bonus',
        'deductions',
        'deduction_breakdown',
        'tax',
        'net_pay',
        'status',
        'payslip_path',
        'notes',
        'processed_by',
        'processed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pay_period_start' => 'date',
            'pay_period_end' => 'date',
            'pay_date' => 'date',
            'basic_salary' => 'decimal:2',
            'allowances' => 'decimal:2',
            'overtime_pay' => 'decimal:2',
            'bonus' => 'decimal:2',
            'deductions' => 'decimal:2',
            'tax' => 'decimal:2',
            'net_pay' => 'decimal:2',
            'allowance_breakdown' => 'array',
            'deduction_breakdown' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payroll) {
            if (!$payroll->payroll_number) {
                $payroll->payroll_number = 'PAY-' . $payroll->year . '-' . str_pad($payroll->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad(Payroll::max('id') + 1, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Get the employee.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who processed the payroll.
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope for paid payrolls.
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope for processed payrolls.
     */
    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    /**
     * Scope for specific month and year.
     */
    public function scopeForMonthYear($query, $month, $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    /**
     * Check if payroll is paid.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Check if payroll is processed.
     */
    public function isProcessed(): bool
    {
        return in_array($this->status, ['processed', 'paid']);
    }

    /**
     * Get month name.
     */
    public function getMonthNameAttribute(): string
    {
        return \Carbon\Carbon::create()->month($this->month)->format('F');
    }
}
