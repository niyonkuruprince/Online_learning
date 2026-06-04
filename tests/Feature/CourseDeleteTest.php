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

class CourseDeleteTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private Lesson $lesson1;
    private Lesson $lesson2;
    private User $student;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing deletion',
            'total_lessons' => 2,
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

        $this->student = User::factory()->create([
            'role' => 'student',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function admin_can_delete_course_with_no_enrollments(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('success');

        // Verify course was deleted
        $this->assertDatabaseMissing('courses', ['id' => $this->course->id]);
        $this->assertDatabaseMissing('lessons', ['course_id' => $this->course->id]);
    }

    /** @test */
    public function admin_cannot_delete_course_with_active_enrollments(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertSessionHas('error');

        // Verify course still exists
        $this->assertDatabaseHas('courses', ['id' => $this->course->id]);
    }

    /** @test */
    public function admin_can_delete_course_with_only_completed_enrollments(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);

        // Student completed both lessons
        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('success');

        // Verify everything was cleaned up
        $this->assertDatabaseMissing('courses', ['id' => $this->course->id]);
        $this->assertDatabaseMissing('lessons', ['course_id' => $this->course->id]);
        $this->assertDatabaseMissing('enrollments', ['course_id' => $this->course->id]);
        $this->assertDatabaseMissing('lesson_user', ['lesson_id' => $this->lesson1->id]);
        $this->assertDatabaseMissing('lesson_user', ['lesson_id' => $this->lesson2->id]);
    }

    /** @test */
    public function course_delete_cascades_to_lessons_and_progress(): void
    {
        // Enroll a student and have them complete some lessons
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 1,
            'status' => 'active',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // First, mark enrollment as completed so we can delete
        Enrollment::where('course_id', $this->course->id)
            ->where('status', 'active')
            ->update(['status' => 'completed']);

        $this->actingAs($this->admin)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertSessionHas('success');

        // Verify all related records are gone
        $this->assertDatabaseMissing('lessons', ['course_id' => $this->course->id]);
        $this->assertDatabaseMissing('enrollments', ['course_id' => $this->course->id]);
        $this->assertDatabaseMissing('lesson_user', ['lesson_id' => $this->lesson1->id]);
    }

    /** @test */
    public function student_cannot_delete_course(): void
    {
        $this->actingAs($this->student)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('courses', ['id' => $this->course->id]);
    }

    /** @test */
    public function guest_cannot_delete_course(): void
    {
        $this->delete(route('admin.courses.destroy', $this->course))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('courses', ['id' => $this->course->id]);
    }



    /** @test */
    public function course_delete_with_multiple_completed_enrollments(): void
    {
        $student2 = User::factory()->create(['role' => 'student']);

        // Enroll two students
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);

        Enrollment::create([
            'user_id' => $student2->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);

        DB::table('lesson_user')->insert([
            ['lesson_id' => $this->lesson1->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $this->student->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson1->id, 'user_id' => $student2->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ['lesson_id' => $this->lesson2->id, 'user_id' => $student2->id, 'completed_at' => now(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.courses.destroy', $this->course))
            ->assertSessionHas('success');

        // Verify all records are cleaned up
        $this->assertDatabaseMissing('courses', ['id' => $this->course->id]);
        $this->assertDatabaseMissing('enrollments', ['course_id' => $this->course->id]);
        $this->assertDatabaseMissing('lesson_user', ['course_id' => $this->course->id]);
    }
}
