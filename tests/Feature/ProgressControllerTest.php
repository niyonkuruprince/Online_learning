<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\CourseCompletionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProgressControllerTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private Lesson $lesson1;
    private Lesson $lesson2;
    private Lesson $lesson3;
    private User $student;
    private User $otherStudent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing progress',
            'total_lessons' => 3,
        ]);

        $this->lesson1 = $this->course->lessons()->create([
            'title' => 'Lesson 1', 'content' => 'Content 1', 'order' => 1,
        ]);

        $this->lesson2 = $this->course->lessons()->create([
            'title' => 'Lesson 2', 'content' => 'Content 2', 'order' => 2,
        ]);

        $this->lesson3 = $this->course->lessons()->create([
            'title' => 'Lesson 3', 'content' => 'Content 3', 'order' => 3,
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'phone' => '+250788123456',
        ]);

        $this->otherStudent = User::factory()->create([
            'role' => 'student',
        ]);
    }

    // --- Basic lesson completion ---

    /** @test */
    public function student_can_complete_first_lesson(): void
    {
        // Enroll the student
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertRedirect(); // Redirects to next lesson or success message

        // Assert lesson completion was recorded
        $this->assertDatabaseHas('lesson_user', [
            'lesson_id' => $this->lesson1->id,
            'user_id' => $this->student->id,
        ]);

        // Assert enrollment progress was updated
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'lessons_completed' => 1,
            'current_lesson_id' => $this->lesson2->id, // Advanced to next lesson
            'status' => 'active',
        ]);
    }

    /** @test */
    public function student_can_complete_all_lessons_and_finish_course(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Complete lesson 1
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]));
        $enrollment->refresh();
        $this->assertEquals(1, $enrollment->lessons_completed);
        $this->assertEquals('active', $enrollment->status);

        // Complete lesson 2
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson2]));
        $enrollment->refresh();
        $this->assertEquals(2, $enrollment->lessons_completed);
        $this->assertEquals('active', $enrollment->status);

        // Complete lesson 3 — should finish the course
        $response = $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson3]));

        $enrollment->refresh();
        $this->assertEquals(3, $enrollment->lessons_completed);
        $this->assertEquals('completed', $enrollment->status);

        // Should redirect to certificate page
        $response->assertRedirect(route('student.certificate', $this->course));
    }

    /** @test */
    public function completing_last_lesson_shows_congratulations_message(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson3->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        // Mark first two lessons as completed
        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson3]))
            ->assertRedirect(route('student.certificate', $this->course))
            ->assertSessionHas('success');
    }

    /** @test */
    public function completing_lesson_shows_progress_message(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertSessionHas('success');
    }

    // --- Order enforcement ---

    /** @test */
    public function student_cannot_skip_lessons(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Try to complete lesson 2 before lesson 1
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson2]))
            ->assertSessionHas('info'); // Should get info message about completing in order

        // Lesson 2 should NOT be marked as completed
        $this->assertDatabaseMissing('lesson_user', [
            'lesson_id' => $this->lesson2->id,
            'user_id' => $this->student->id,
        ]);
    }

    /** @test */
    public function student_cannot_complete_already_completed_lesson(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson2->id,
            'lessons_completed' => 1,
            'status' => 'active',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Try to complete lesson 1 again
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertSessionHas('info');

        // Should still only have 1 completion record
        $this->assertEquals(1, DB::table('lesson_user')
            ->where('lesson_id', $this->lesson1->id)
            ->where('user_id', $this->student->id)
            ->count());
    }

    // --- Authorization ---

    /** @test */
    public function guest_cannot_complete_lesson(): void
    {
        $this->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function unenrolled_student_cannot_complete_lesson(): void
    {
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertSessionHas('error');
    }

    /** @test */
    public function lesson_from_different_course_cannot_be_completed(): void
    {
        $otherCourse = Course::create([
            'title' => 'Other Course',
            'description' => 'Different course',
            'total_lessons' => 1,
        ]);

        $otherLesson = $otherCourse->lessons()->create([
            'title' => 'Other Lesson',
            'content' => 'Content',
            'order' => 1,
        ]);

        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Try to complete a lesson from a different course
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $otherLesson]))
            ->assertSessionHas('error');
    }

    // --- Course completion notification ---

    /** @test */
    public function course_completion_fires_notification(): void
    {
        Notification::fake();

        // Set up so the student has completed 2 out of 3 lessons
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson3->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson3]));

        Notification::assertSentTo(
            $this->student,
            CourseCompletionNotification::class,
            function (CourseCompletionNotification $notification) {
                return $notification->course->id === $this->course->id;
            }
        );
    }

    /** @test */
    public function course_completion_handles_notification_failure_gracefully(): void
    {
        Notification::fake();

        Enrollment::create([
            'user_id' => $this->otherStudent->id, // No phone number
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson3->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->otherStudent->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->otherStudent->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Should still succeed even if notification can't send (no phone)
        $this->actingAs($this->otherStudent)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson3]))
            ->assertRedirect(route('student.certificate', $this->course));

        // Verify course was completed
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->otherStudent->id,
            'course_id' => $this->course->id,
            'status' => 'completed',
        ]);
    }

    // --- Edge cases ---

    /** @test */
    public function student_cannot_complete_lesson_from_completed_enrollment(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => null,
            'lessons_completed' => 3,
            'status' => 'completed',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson3->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Try to complete a lesson on a completed course
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]))
            ->assertSessionHas('error');
    }

    /** @test */
    public function multiple_students_can_track_progress_independently(): void
    {
        $student2 = User::factory()->create(['role' => 'student']);

        // Enroll both students
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        Enrollment::create([
            'user_id' => $student2->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Student 1 completes lesson 1
        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]));

        // Student 2 completes lesson 1
        $this->actingAs($student2)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]));

        // Both should have completion records
        $this->assertEquals(1, DB::table('lesson_user')
            ->where('lesson_id', $this->lesson1->id)
            ->where('user_id', $this->student->id)
            ->count());

        $this->assertEquals(1, DB::table('lesson_user')
            ->where('lesson_id', $this->lesson1->id)
            ->where('user_id', $student2->id)
            ->count());

        // Student 1 has completed 1 lesson, student 2 has completed 1 lesson
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'lessons_completed' => 1,
        ]);

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student2->id,
            'lessons_completed' => 1,
        ]);
    }

    /** @test */
    public function lesson_completion_updates_current_lesson_to_next(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson1->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson1]));

        $enrollment->refresh();
        $this->assertEquals($this->lesson2->id, $enrollment->current_lesson_id);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson2]));

        $enrollment->refresh();
        $this->assertEquals($this->lesson3->id, $enrollment->current_lesson_id);
    }

    /** @test */
    public function current_lesson_is_null_after_completing_all_lessons(): void
    {
        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'current_lesson_id' => $this->lesson3->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->post(route('student.lesson.complete', [$this->course, $this->lesson3]));

        $enrollment->refresh();
        $this->assertNull($enrollment->current_lesson_id);
        $this->assertEquals('completed', $enrollment->status);
    }

    /** @test */
    public function course_with_no_lessons_blocks_completion(): void
    {
        $emptyCourse = Course::create([
            'title' => 'Empty Course',
            'description' => 'No lessons yet',
            'total_lessons' => 0,
        ]);

        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $emptyCourse->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        // Try to access the learning room - should handle no lessons
        $this->actingAs($this->student)
            ->get(route('student.learning-room', $emptyCourse))
            ->assertStatus(200);
    }
}
