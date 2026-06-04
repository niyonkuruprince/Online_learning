<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\CourseCompletionNotification;
use App\Notifications\EnrollmentNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    /**
     * Enroll the authenticated user in a course.
     */
    public function store(Course $course): RedirectResponse
    {
        $user = auth()->user();

        // Prevent duplicate enrollment
        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return back()->with('info', 'You are already enrolled in this course.');
        }

        // Find the first lesson to set as current
        $firstLesson = $course->lessons()->orderBy('order')->first();

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'current_lesson_id' => $firstLesson?->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Fire notification
        try {
            $user->notify(new EnrollmentNotification($course));
        } catch (\Exception $e) {
            logger()->warning('Failed to send enrollment SMS notification', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Redirect to the learning room with the first lesson
        if ($firstLesson) {
            return redirect()->route('student.learning-room-with-lesson', [$course, $firstLesson])
                ->with('success', 'Successfully enrolled in "' . $course->title . '"! Start with the first lesson below.');
        }

        return redirect()->route('student.dashboard')
            ->with('success', 'Successfully enrolled in "' . $course->title . '"!');
    }

    /**
     * Show form to create an enrollment (admin).
     */
    public function adminCreate(): View
    {
        $students = User::where('role', 'student')->orderBy('name')->get();
        $courses = Course::orderBy('title')->get();

        return view('admin.enrollments.create', compact('students', 'courses'));
    }

    /**
     * Store a new enrollment (admin).
     */
    public function adminStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $course = Course::findOrFail($validated['course_id']);

        // Prevent duplicate enrollment
        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return back()->with('error', $user->name . ' is already enrolled in "' . $course->title . '".')
                ->withInput();
        }

        $firstLesson = $course->lessons()->orderBy('order')->first();

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'current_lesson_id' => $firstLesson?->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Fire notification
        try {
            $user->notify(new EnrollmentNotification($course));
        } catch (\Exception $e) {
            logger()->warning('Failed to send enrollment SMS notification', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('admin.enrollments')
            ->with('success', $user->name . ' has been enrolled in "' . $course->title . '".');
    }

    /**
     * Force mark an enrollment as completed (admin only).
     */
    public function adminForceComplete(Enrollment $enrollment): RedirectResponse
    {
        if ($enrollment->status === 'completed') {
            return back()->with('info', 'This enrollment is already marked as completed.');
        }

        $enrollment->update([
            'lessons_completed' => $enrollment->course->total_lessons,
            'status' => 'completed',
        ]);

        // Fire completion notification
        try {
            $enrollment->user->notify(new CourseCompletionNotification($enrollment->course));
        } catch (\Exception $e) {
            logger()->warning('Failed to send course completion SMS notification', [
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('admin.enrollments')
            ->with('success', $enrollment->user->name . ' has been marked as completed for "' . $enrollment->course->title . '". A certificate is now available and a notification has been sent.');
    }

    /**
     * Unenroll the authenticated user from a course.
     */
    public function destroy(Course $course): RedirectResponse
    {
        $user = auth()->user();

        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return back()->with('error', 'You are not enrolled in this course.');
        }

        if ($enrollment->status === 'completed') {
            return back()->with('error', 'You cannot unenroll from a completed course.');
        }

        try {
            // Remove completed lesson records
            $completedLessonIds = $course->lessons()->pluck('id');
            DB::table('lesson_user')
                ->where('user_id', $user->id)
                ->whereIn('lesson_id', $completedLessonIds)
                ->delete();

            $enrollment->delete();

            return redirect()->route('student.courses')
                ->with('success', 'You have been unenrolled from "' . $course->title . '". You can re-enroll anytime.');
        } catch (\Exception $e) {
            logger()->error('Failed to unenroll user', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while unenrolling. Please try again.');
        }
    }

    /**
     * Show the student's enrollment history.
     */
    public function history(): View
    {
        $user = auth()->user();

        $enrollments = $user->enrollments()
            ->with('course')
            ->latest()
            ->get();

        return view('student.history', compact('enrollments'));
    }

    /**
     * Display all enrollments for admin.
     */
    public function adminIndex(): View
    {
        $enrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->paginate(15);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    /**
     * Show the student's learning room for a course with a specific lesson.
     */
    public function learningRoom(Course $course, ?Lesson $lesson = null): View
    {
        $user = auth()->user();

        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->firstOrFail();

        // Load all lessons for the course
        $allLessons = $course->lessons()->orderBy('order')->get();

        // Determine which lesson to show
        if ($lesson && $lesson->course_id === $course->id) {
            $currentLesson = $lesson;
        } elseif ($enrollment->current_lesson_id) {
            $currentLesson = $allLessons->firstWhere('id', $enrollment->current_lesson_id);
        } else {
            $currentLesson = $allLessons->first();
        }

        // If no lessons exist, show empty state
        if (!$currentLesson) {
            $progress = 0;
            return view('student.learning-room', compact('course', 'enrollment', 'progress', 'allLessons'))
                ->with('noLessons', true);
        }

        // Get completed lesson IDs
        $completedLessonIds = DB::table('lesson_user')
            ->where('user_id', $user->id)
            ->whereIn('lesson_id', $allLessons->pluck('id'))
            ->pluck('lesson_id')
            ->toArray();

        $progress = $enrollment->progressPercentage();

        return view('student.learning-room', compact(
            'course',
            'enrollment',
            'currentLesson',
            'allLessons',
            'completedLessonIds',
            'progress'
        ));
    }
}
