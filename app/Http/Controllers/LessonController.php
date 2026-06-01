<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    /**
     * Display the lessons for a course (admin).
     */
    public function index(Course $course): View
    {
        $lessons = $course->lessons()->orderBy('order')->get();

        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    /**
     * Show form to create a new lesson.
     */
    public function create(Course $course): View
    {
        $nextOrder = $course->lessons()->max('order') + 1;

        return view('admin.lessons.create', compact('course', 'nextOrder'));
    }

    /**
     * Store a newly created lesson.
     */
    public function store(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['url'],
            'order' => ['required', 'integer', 'min:1'],
        ]);

        $lesson = $course->lessons()->create($validated);

        // Sync total_lessons count on the course
        $course->update([
            'total_lessons' => $course->lessons()->count(),
        ]);

        return redirect()->route('admin.courses.lessons.index', $course)
            ->with('success', "Lesson \"{$lesson->title}\" created successfully.");
    }

    /**
     * Show form to edit a lesson.
     */
    public function edit(Course $course, Lesson $lesson): View
    {
        return view('admin.lessons.edit', compact('course', 'lesson'));
    }

    /**
     * Update the specified lesson.
     */
    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'video_url' => ['nullable', 'url'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['url'],
            'order' => ['required', 'integer', 'min:1'],
        ]);

        $lesson->update($validated);

        return redirect()->route('admin.courses.lessons.index', $course)
            ->with('success', "Lesson \"{$lesson->title}\" updated successfully.");
    }

    /**
     * Remove the specified lesson.
     */
    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $lesson->delete();

        // Re-sync total_lessons
        $course->update([
            'total_lessons' => $course->lessons()->count(),
        ]);

        // Re-order remaining lessons
        $course->lessons()->orderBy('order')->get()->each(function ($l, $index) {
            $l->update(['order' => $index + 1]);
        });

        return redirect()->route('admin.courses.lessons.index', $course)
            ->with('success', 'Lesson deleted successfully.');
    }

    /**
     * Show a specific lesson content (admin preview).
     */
    public function show(Course $course, Lesson $lesson): View
    {
        return view('admin.lessons.show', compact('course', 'lesson'));
    }
}
