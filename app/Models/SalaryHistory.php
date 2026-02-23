<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryHistory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'salary',
        'effective_date',
        'reason',
        'notes',
        'approved_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    /**
     * Get the employee.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who approved the salary change.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope for specific reason.
     */
    public function scopeOfReason($query, $reason)
    {
        return $query->where('reason', $reason);
    }

    /**
     * Scope ordered by effective date.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('effective_date', 'desc');
    }

    /**
     * Get reason label.
     */
    public function getReasonLabelAttribute(): string
    {
        return match($this->reason) {
            'initial' => 'Initial Salary',
            'increment' => 'Salary Increment',
            'promotion' => 'Promotion',
            'adjustment' => 'Adjustment',
            'demotion' => 'Demotion',
            default => ucfirst($this->reason),
        };
    }
}
