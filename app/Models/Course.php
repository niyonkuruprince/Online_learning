<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'instructor',
        'duration',
        'total_lessons',
    ];

    /**
     * Get the users enrolled in this course.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot(['lessons_completed', 'status', 'created_at', 'current_lesson_id'])
            ->withTimestamps();
    }

    /**
     * Get the enrollments for this course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the lessons for this course.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * Get the materials for this course.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class)->active()->latest();
    }

    /**
     * Get the reviews for this course.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the approved reviews for this course.
     */
    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->approved()->latest();
    }

    /**
     * Get the average rating for this course.
     */
    public function averageRating(): float
    {
        return round($this->approvedReviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Get the total number of reviews.
     */
    public function reviewsCount(): int
    {
        return $this->approvedReviews()->count();
    }

    /**
     * Check if a specific user has reviewed this course.
     */
    public function isReviewedBy(User $user): bool
    {
        return $this->reviews()->where('user_id', $user->id)->exists();
    }

    /**
     * Get the number of active students.
     */
    public function activeStudentsCount(): int
    {
        return $this->enrollments()->where('status', 'active')->count();
    }

    /**
     * Get the completion rate as a percentage.
     */
    public function completionRate(): float
    {
        $total = $this->enrollments()->count();
        if ($total === 0) {
            return 0;
        }

        $completed = $this->enrollments()->where('status', 'completed')->count();

        return round(($completed / $total) * 100, 1);
    }
}
