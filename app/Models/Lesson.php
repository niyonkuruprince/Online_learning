<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'content',
        'video_url',
        'attachments',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
            'order' => 'integer',
        ];
    }

    /**
     * Get the course that owns this lesson.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the users who have completed this lesson.
     */
    public function completedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lesson_user')
            ->withPivot('completed_at')
            ->withTimestamps();
    }

    /**
     * Check if a specific user has completed this lesson.
     */
    public function isCompletedBy(User $user): bool
    {
        return $this->completedBy()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Get the next lesson in the course sequence.
     */
    public function next(): ?Lesson
    {
        return $this->course->lessons()
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();
    }

    /**
     * Get the previous lesson in the course sequence.
     */
    public function previous(): ?Lesson
    {
        return $this->course->lessons()
            ->where('order', '<', $this->order)
            ->reorder()
            ->orderByDesc('order')
            ->first();
    }

    /**
     * Get the content as HTML (renders text with line breaks).
     */
    public function contentAsHtml(): string
    {
        return nl2br(e($this->content));
    }
}
