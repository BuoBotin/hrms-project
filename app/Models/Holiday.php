<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'date',
        'type',
        'description',
        'is_recurring',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_recurring' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope for active holidays.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for public holidays.
     */
    public function scopePublic($query)
    {
        return $query->where('type', 'public');
    }

    /**
     * Scope for company holidays.
     */
    public function scopeCompany($query)
    {
        return $query->where('type', 'company');
    }

    /**
     * Scope for holidays in date range.
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope for upcoming holidays.
     */
    public function scopeUpcoming($query, $count = 5)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->limit($count);
    }

    /**
     * Check if holiday is today.
     */
    public function isToday(): bool
    {
        return $this->date->isToday();
    }

    /**
     * Check if holiday is in the future.
     */
    public function isUpcoming(): bool
    {
        return $this->date->isFuture();
    }
}
