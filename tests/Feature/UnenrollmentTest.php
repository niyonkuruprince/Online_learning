<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class UnenrollmentTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private Lesson $lesson1;
    private Lesson $lesson2;
    private Lesson $lesson3;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing unenrollment',
            'total_lessons' => 3,
        ]);

        $this->lesson1 = $this->course->lessons()->create([
            'title' => 'Lesson 1',
            'content' => 'Content for lesson 1',
            'order' => 1,
        ]);

        $this->lesson2 = $this->course->lessons()->create([
            'title' => 'Lesson 2',
            'content' => 'Content for lesson 2',
            'order' => 2,
        ]);

        $this->lesson3 = $this->course->lessons()->create([
            'title' => 'Lesson 3',
            'content' => 'Content for lesson 3',
            'order' => 3,
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
        ]);
    }

    /** @test */
    public function student_can_unenroll_from_active_course(): void
    {
        // Enroll the student and complete some lessons
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 2,
            'current_lesson_id' => $this->lesson3->id,
            'status' => 'active',
        ]);

        // Mark 2 lessons as completed in lesson_user
        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($this->student)
            ->delete(route('student.unenroll', $this->course))
            ->assertRedirect(route('student.courses'))
            ->assertSessionHas('success');

        // Verify enrollment was deleted
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        // Verify lesson_user records were deleted
        $this->assertDatabaseMissing('lesson_user', [
            'user_id' => $this->student->id,
            'lesson_id' => $this->lesson1->id,
        ]);
        $this->assertDatabaseMissing('lesson_user', [
            'user_id' => $this->student->id,
            'lesson_id' => $this->lesson2->id,
        ]);
    }

    /** @test */
    public function student_can_re_enroll_after_unenrolling(): void
    {
        // Enroll then unenroll
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->delete(route('student.unenroll', $this->course))
            ->assertRedirect();

        // Re-enroll
        $this->actingAs($this->student)
            ->post(route('student.enroll', $this->course))
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'status' => 'active',
        ]);
    }

    /** @test */
    public function student_cannot_unenroll_from_non_enrolled_course(): void
    {
        $this->actingAs($this->student)
            ->delete(route('student.unenroll', $this->course))
            ->assertSessionHas('error')
            ->assertStatus(302);

        $this->assertEquals(0, Enrollment::where('user_id', $this->student->id)->count());
    }

    /** @test */
    public function student_cannot_unenroll_from_completed_course(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);

        $this->actingAs($this->student)
            ->delete(route('student.unenroll', $this->course))
            ->assertSessionHas('error');

        // Verify enrollment still exists
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function guest_cannot_unenroll(): void
    {
        $this->delete(route('student.unenroll', $this->course))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function unenroll_removes_only_that_users_progress(): void
    {
        // Two students enrolled in the same course
        $student2 = User::factory()->create(['role' => 'student']);

        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        Enrollment::create([
            'user_id' => $student2->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 1,
            'status' => 'active',
        ]);

        // Both students have some lesson records
        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson1->id, 'user_id' => $student2->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Student 1 unenrolls
        $this->actingAs($this->student)
            ->delete(route('student.unenroll', $this->course))
            ->assertRedirect();

        // Student 1's enrollment should be gone
        $this->assertDatabaseMissing('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        // Student 1's lesson records should be gone
        $this->assertDatabaseMissing('lesson_user', [
            'user_id' => $this->student->id,
        ]);

        // Student 2's enrollment should still exist
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student2->id,
            'course_id' => $this->course->id,
        ]);

        // Student 2's lesson records should remain
        $this->assertDatabaseHas('lesson_user', [
            'user_id' => $student2->id,
            'lesson_id' => $this->lesson1->id,
        ]);
    }


}
