<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'department_id',
        'title',
        'location',
        'type',
        'description',
        'requirements',
        'responsibilities',
        'salary_range',
        'positions',
        'posted_date',
        'closing_date',
        'status',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'posted_date' => 'date',
            'closing_date' => 'date',
            'positions' => 'integer',
        ];
    }

    /**
     * Get the department.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the user who created the posting.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get applicants for this job.
     */
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    /**
     * Get interviews for this job.
     */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    /**
     * Scope for published jobs.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('closing_date')
                  ->orWhere('closing_date', '>=', now());
            });
    }

    /**
     * Scope for active jobs.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['draft', 'published']);
    }

    /**
     * Scope for closed jobs.
     */
    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    /**
     * Check if job is accepting applications.
     */
    public function isAcceptingApplications(): bool
    {
        return $this->status === 'published' 
            && (!$this->closing_date || $this->closing_date->isFuture());
    }

    /**
     * Get applicant count by status.
     */
    public function getApplicantCountByStatusAttribute(): array
    {
        return [
            'total' => $this->applicants()->count(),
            'new' => $this->applicants()->where('status', 'new')->count(),
            'screening' => $this->applicants()->where('status', 'screening')->count(),
            'interview' => $this->applicants()->where('status', 'interview')->count(),
            'offer' => $this->applicants()->where('status', 'offer')->count(),
            'hired' => $this->applicants()->where('status', 'hired')->count(),
            'rejected' => $this->applicants()->where('status', 'rejected')->count(),
        ];
    }

    /**
     * Get type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'internship' => 'Internship',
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
            'published' => 'green',
            'closed' => 'red',
            default => 'gray',
        };
    }
}
