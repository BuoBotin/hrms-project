<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appraisal extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'appraisal_date',
        'review_period_start',
        'review_period_end',
        'type',
        'overall_rating',
        'strengths',
        'areas_for_improvement',
        'comments',
        'employee_comments',
        'status',
        'submitted_at',
        'acknowledged_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appraisal_date' => 'date',
            'overall_rating' => 'decimal:2',
            'submitted_at' => 'date',
            'acknowledged_at' => 'date',
        ];
    }

    /**
     * Get the employee being appraised.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the reviewer.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get appraisal items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(AppraisalItem::class);
    }

    /**
     * Scope for submitted appraisals.
     */
    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Scope for completed appraisals.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for draft appraisals.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Calculate overall rating from items.
     */
    public function calculateOverallRating(): float
    {
        $items = $this->items()->whereNotNull('rating')->get();
        
        if ($items->isEmpty()) {
            return 0;
        }

        $totalWeight = $items->sum('weight');
        $weightedSum = $items->sum(fn($item) => $item->rating * $item->weight);

        return $totalWeight > 0 ? round($weightedSum / $totalWeight, 2) : 0;
    }

    /**
     * Get type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'probation' => 'Probation Review',
            'annual' => 'Annual Review',
            'mid_year' => 'Mid-Year Review',
            'project' => 'Project Review',
            default => ucfirst($this->type),
        };
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'gray',
            'submitted' => 'yellow',
            'acknowledged' => 'blue',
            'completed' => 'green',
            default => 'gray',
        };
    }
}
