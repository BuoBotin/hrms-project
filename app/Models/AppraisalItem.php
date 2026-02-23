<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppraisalItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'appraisal_id',
        'goal_id',
        'category',
        'description',
        'rating',
        'comments',
        'weight',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
            'weight' => 'integer',
        ];
    }

    /**
     * Get the appraisal.
     */
    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class);
    }

    /**
     * Get the goal (if applicable).
     */
    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }

    /**
     * Get rating label.
     */
    public function getRatingLabelAttribute(): string
    {
        if (!$this->rating) {
            return 'Not Rated';
        }

        if ($this->rating >= 4.5) {
            return 'Outstanding';
        } elseif ($this->rating >= 4.0) {
            return 'Excellent';
        } elseif ($this->rating >= 3.5) {
            return 'Very Good';
        } elseif ($this->rating >= 3.0) {
            return 'Good';
        } elseif ($this->rating >= 2.5) {
            return 'Satisfactory';
        } elseif ($this->rating >= 2.0) {
            return 'Needs Improvement';
        } else {
            return 'Unsatisfactory';
        }
    }

    /**
     * Get rating color.
     */
    public function getRatingColorAttribute(): string
    {
        if (!$this->rating) {
            return 'gray';
        }

        if ($this->rating >= 4.0) {
            return 'green';
        } elseif ($this->rating >= 3.0) {
            return 'blue';
        } elseif ($this->rating >= 2.0) {
            return 'yellow';
        } else {
            return 'red';
        }
    }
}
