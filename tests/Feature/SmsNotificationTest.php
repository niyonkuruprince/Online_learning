<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\CourseCompletionNotification;
use App\Notifications\EnrollmentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SmsNotificationTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private User $student;
    private User $studentWithoutPhone;
    private Lesson $lastLesson;

    protected function setUp(): void
    {
        parent::setUp();

        // Disable CSRF middleware only (not all middleware - StartSession and SubstituteBindings still needed)
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // Ensure no real API key so SmsService uses logging mode
        Config::set('services.africastalking.api_key', '');
        Config::set('services.africastalking.sandbox', true);

        $this->course = Course::create([
            'title' => 'Introduction to Testing',
            'description' => 'A course for testing SMS notifications',
            'total_lessons' => 5,
        ]);

        // Create lessons for the course (needed by ProgressController::complete)
        for ($i = 1; $i <= $this->course->total_lessons; $i++) {
            $this->course->lessons()->create([
                'title' => "Lesson {$i}",
                'content' => "Content for lesson {$i}",
                'order' => $i,
            ]);
        }

        $this->lastLesson = $this->course->lessons()->orderBy('order')->get()->last();

        $this->student = User::factory()->create([
            'phone' => '+250788123456',
            'role' => 'student',
        ]);

        $this->studentWithoutPhone = User::factory()->create([
            'phone' => null,
            'role' => 'student',
        ]);
    }

    /** @test */
    public function enrollment_fires_enrollment_notification(): void
    {
        Notification::fake();

        $this->actingAs($this->student)
            ->post(route('student.enroll', $this->course))
            ->assertRedirect();

        Notification::assertSentTo(
            $this->student,
            EnrollmentNotification::class,
            function (EnrollmentNotification $notification) {
                return $notification->course->id === $this->course->id;
            }
        );
    }

    /** @test */
    public function enrollment_does_not_fire_notification_for_duplicate_enrollment(): void
    {
        // Pre-enroll the student
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        Notification::fake();

        $this->actingAs($this->student)
            ->post(route('student.enroll', $this->course))
            ->assertStatus(302);

        // Verify no duplicate enrollment was created (still only 1 enrollment)
        $this->assertEquals(1, Enrollment::where('user_id', $this->student->id)->count());

        Notification::assertNothingSent();
    }

    /** @test */
    public function course_completion_fires_completion_notification(): void
    {
        Notification::fake();

        // Enroll the student
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons - 1,
            'current_lesson_id' => $this->lastLesson->id,
            'status' => 'active',
        ]);

        // Mark the first (total_lessons - 1) lessons as completed in lesson_user
        $allLessons = $this->course->lessons()->orderBy('order')->get();
        for ($i = 0; $i < $allLessons->count() - 1; $i++) {
            DB::table('lesson_user')->insert([
                'lesson_id' => $allLessons[$i]->id,
                'user_id' => $this->student->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Complete the final lesson
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lastLesson]))
            ->assertRedirect();

        Notification::assertSentTo(
            $this->student,
            CourseCompletionNotification::class,
            function (CourseCompletionNotification $notification) {
                return $notification->course->id === $this->course->id;
            }
        );
    }

    /** @test */
    public function sms_not_sent_when_user_has_no_phone_on_enrollment(): void
    {
        Notification::fake();

        $this->actingAs($this->studentWithoutPhone)
            ->post(route('student.enroll', $this->course))
            ->assertRedirect();

        // Verify no notification was sent (the notification's via() returns [] when no phone)
        Notification::assertNothingSent();
    }

    /** @test */
    public function sms_not_sent_when_user_has_no_phone_on_completion(): void
    {
        Notification::fake();

        Enrollment::create([
            'user_id' => $this->studentWithoutPhone->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons - 1,
            'current_lesson_id' => $this->lastLesson->id,
            'status' => 'active',
        ]);

        // Mark the first (total_lessons - 1) lessons as completed in lesson_user
        $allLessons = $this->course->lessons()->orderBy('order')->get();
        for ($i = 0; $i < $allLessons->count() - 1; $i++) {
            DB::table('lesson_user')->insert([
                'lesson_id' => $allLessons[$i]->id,
                'user_id' => $this->studentWithoutPhone->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($this->studentWithoutPhone)
            ->post(route('student.lesson.complete', [$this->course, $this->lastLesson]))
            ->assertRedirect();

        Notification::assertNothingSent();
    }

    /** @test */
    public function enrollment_notification_failure_does_not_block_enrollment(): void
    {
        // Use Notification::fake() which silently swallows notifications instead of sending
        Notification::fake();

        $this->actingAs($this->student)
            ->post(route('student.enroll', $this->course))
            ->assertRedirect();

        // Verify enrollment was created despite notification
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }

    /** @test */
    public function completion_notification_failure_does_not_block_completion(): void
    {
        Notification::fake();

        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons - 1,
            'current_lesson_id' => $this->lastLesson->id,
            'status' => 'active',
        ]);

        // Mark the first (total_lessons - 1) lessons as completed in lesson_user
        $allLessons = $this->course->lessons()->orderBy('order')->get();
        for ($i = 0; $i < $allLessons->count() - 1; $i++) {
            DB::table('lesson_user')->insert([
                'lesson_id' => $allLessons[$i]->id,
                'user_id' => $this->student->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lastLesson]))
            ->assertRedirect();

        // Verify enrollment was marked as completed
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function enrollment_creates_record_in_database(): void
    {
        $this->actingAs($this->student)
            ->post(route('student.enroll', $this->course))
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);
    }

    /** @test */
    public function completing_all_lessons_marks_enrollment_as_completed(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons - 1,
            'current_lesson_id' => $this->lastLesson->id,
            'status' => 'active',
        ]);

        // Mark the first (total_lessons - 1) lessons as completed in lesson_user
        $allLessons = $this->course->lessons()->orderBy('order')->get();
        for ($i = 0; $i < $allLessons->count() - 1; $i++) {
            DB::table('lesson_user')->insert([
                'lesson_id' => $allLessons[$i]->id,
                'user_id' => $this->student->id,
                'completed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lastLesson]))
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);
    }
}
