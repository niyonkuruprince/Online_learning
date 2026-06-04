<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of courses (admin view).
     */
    public function index(Request $request): View
    {
        $query = Course::withCount('enrollments');

        // Search functionality
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('instructor', 'like', "%{$search}%");
            });
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create(): View
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'instructor' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:100'],
            'total_lessons' => ['required', 'integer', 'min:1', 'max:100'],
            'image' => ['nullable', 'url'],
        ]);

        try {
            Course::create($validated);

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course created successfully.');
        } catch (\Exception $e) {
            logger()->error('Failed to create course', [
                'error' => $e->getMessage(),
                'data' => $validated,
            ]);

            return back()->with('error', 'An error occurred while creating the course. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): View
    {
        $course->loadCount('enrollments');
        $course->load('enrollments.user');

        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course): View
    {
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'instructor' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:100'],
            'total_lessons' => ['required', 'integer', 'min:1', 'max:100'],
            'image' => ['nullable', 'url'],
        ]);

        try {
            $course->update($validated);

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course updated successfully.');
        } catch (\Exception $e) {
            logger()->error('Failed to update course', [
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while updating the course. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Course $course): RedirectResponse
    {
        try {
            // Check if there are active enrollments
            if ($course->enrollments()->where('status', 'active')->exists()) {
                return back()->with('error', 'Cannot delete a course with active enrollments. Please unenroll all students first.');
            }

            // Clean up related data
            $lessonIds = $course->lessons()->pluck('id');

            // Remove lesson completion records
            DB::table('lesson_user')
                ->whereIn('lesson_id', $lessonIds)
                ->delete();

            // Remove enrollments
            $course->enrollments()->delete();

            // Delete lessons
            $course->lessons()->delete();

            // Delete the course
            $course->delete();

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course deleted successfully.');
        } catch (\Exception $e) {
            logger()->error('Failed to delete course', [
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while deleting the course. Please try again.');
        }
    }

    /**
     * Display available courses for students.
     */
    public function available(): View
    {
        $courses = Course::withCount('enrollments')->latest()->paginate(12);

        return view('student.courses', compact('courses'));
    }
}
