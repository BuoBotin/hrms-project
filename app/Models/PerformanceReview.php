<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceReview extends Model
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
        'review_date',
        'review_type',
        'review_period_start_month',
        'review_period_end_month',
        'review_period_year',
        'goals',
        'achievements',
        'areas_for_improvement',
        'overall_rating',
        'rating_breakdown',
        'reviewer_feedback',
        'employee_comments',
        'status',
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
            'review_date' => 'date',
            'overall_rating' => 'decimal:2',
            'rating_breakdown' => 'array',
            'acknowledged_at' => 'datetime',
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
     * Get the reviewer.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Scope for specific review type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('review_type', $type);
    }

    /**
     * Scope for acknowledged reviews.
     */
    public function scopeAcknowledged($query)
    {
        return $query->where('status', 'acknowledged');
    }

    /**
     * Check if review is acknowledged.
     */
    public function isAcknowledged(): bool
    {
        return $this->status === 'acknowledged';
    }

    /**
     * Get rating label.
     */
    public function getRatingLabelAttribute(): string
    {
        if (!$this->overall_rating) {
            return 'Not Rated';
        }

        if ($this->overall_rating >= 4.5) {
            return 'Outstanding';
        } elseif ($this->overall_rating >= 4.0) {
            return 'Excellent';
        } elseif ($this->overall_rating >= 3.5) {
            return 'Very Good';
        } elseif ($this->overall_rating >= 3.0) {
            return 'Good';
        } elseif ($this->overall_rating >= 2.5) {
            return 'Satisfactory';
        } elseif ($this->overall_rating >= 2.0) {
            return 'Needs Improvement';
        } else {
            return 'Unsatisfactory';
        }
    }
}
