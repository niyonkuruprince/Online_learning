<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Notifications\CourseCompletionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    /**
     * Mark a specific lesson as complete and advance to the next one.
     */
    public function complete(Course $course, Lesson $lesson): RedirectResponse
    {
        try {
            $user = auth()->user();

            $enrollment = $user->enrollments()
                ->where('course_id', $course->id)
                ->where('status', 'active')
                ->firstOrFail();

            // Verify this lesson belongs to this course
            if ($lesson->course_id !== $course->id) {
                return back()->with('error', 'This lesson does not belong to this course.');
            }

            // Verify the lesson is the next one to complete (order enforcement)
            $completedIds = DB::table('lesson_user')
                ->where('user_id', $user->id)
                ->whereIn('lesson_id', $course->lessons()->pluck('id'))
                ->pluck('lesson_id');

            $orderedLessons = $course->lessons()->orderBy('order')->pluck('id');

            // Find the first uncompleted lesson
            $nextLessonId = $orderedLessons->first(fn ($id) => !$completedIds->contains($id));

            if ($lesson->id !== $nextLessonId) {
                return back()->with('info', 'Please complete the lessons in order.');
            }

            // Mark lesson as completed
            DB::table('lesson_user')->insert([
                'lesson_id' => $lesson->id,
                'user_id' => $user->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update enrollment progress
            $newCount = $completedIds->count() + 1;
            $enrollment->update([
                'lessons_completed' => $newCount,
                'current_lesson_id' => $orderedLessons->filter(fn ($id) => !$completedIds->contains($id) && $id !== $lesson->id)->first(),
            ]);

            // Check if course is now complete
            if ($newCount >= $course->total_lessons) {
                $enrollment->update(['status' => 'completed']);

                // Fire notification
                try {
                    $user->notify(new CourseCompletionNotification($course));
                } catch (\Exception $e) {
                    logger()->warning('Failed to send course completion SMS notification', [
                        'user_id' => $user->id,
                        'course_id' => $course->id,
                        'error' => $e->getMessage(),
                    ]);
                }

                return redirect()->route('student.certificate', $course)
                    ->with('success', '🎉 Congratulations! You have completed the course! A certificate has been generated.');
            }

            return redirect()->route('student.learning-room-with-lesson', [$course, $enrollment->current_lesson_id])
                ->with('success', "✅ \"{$lesson->title}\" completed! " . ($newCount) . "/{$course->total_lessons} lessons done.");
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'You are not actively enrolled in this course. Please enroll first.');
        } catch (\Exception $e) {
            logger()->error('Failed to complete lesson', [
                'user_id' => auth()->id(),
                'course_id' => $course->id,
                'lesson_id' => $lesson->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while completing the lesson. Please try again.');
        }
    }
}
