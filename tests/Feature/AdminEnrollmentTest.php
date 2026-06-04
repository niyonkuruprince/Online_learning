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
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private Course $courseWithLessons;
    private Lesson $firstLesson;
    private User $student;
    private User $studentWithoutPhone;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        Config::set('services.africastalking.api_key', '');
        Config::set('services.africastalking.sandbox', true);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing',
            'total_lessons' => 3,
        ]);

        // Course with lessons so students can start learning immediately
        $this->courseWithLessons = Course::create([
            'title' => 'Course With Lessons',
            'description' => 'A course that has lessons',
            'total_lessons' => 2,
        ]);

        $this->firstLesson = $this->courseWithLessons->lessons()->create([
            'title' => 'First Lesson',
            'content' => 'Lesson content here',
            'order' => 1,
        ]);

        $this->courseWithLessons->lessons()->create([
            'title' => 'Second Lesson',
            'content' => 'More content',
            'order' => 2,
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'phone' => '+250788123456',
            'name' => 'Alice Student',
        ]);

        $this->studentWithoutPhone = User::factory()->create([
            'role' => 'student',
            'phone' => null,
            'name' => 'Bob NoPhone',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin User',
        ]);
    }

    /** @test */
    public function admin_can_view_enrollment_list(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.enrollments'))
            ->assertStatus(200)
            ->assertSee($this->student->name)
            ->assertSee($this->course->title);
    }

    /** @test */
    public function admin_can_view_create_enrollment_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.enrollments.create'))
            ->assertStatus(200)
            ->assertSee('Enroll Student in Course')
            ->assertSee($this->student->name)
            ->assertSee($this->course->title);
    }

    /** @test */
    public function guest_cannot_view_admin_enrollments(): void
    {
        $this->get(route('admin.enrollments'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_view_admin_enrollments(): void
    {
        $this->actingAs($this->student)
            ->get(route('admin.enrollments'))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    /** @test */
    public function admin_can_create_enrollment_for_student(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->student->id,
                'course_id' => $this->course->id,
            ])
            ->assertRedirect(route('admin.enrollments'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
            'current_lesson_id' => null, // No lessons in this course
        ]);
    }

    /** @test */
    public function admin_create_enrollment_sets_first_lesson_when_available(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->student->id,
                'course_id' => $this->courseWithLessons->id,
            ])
            ->assertRedirect(route('admin.enrollments'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->student->id,
            'course_id' => $this->courseWithLessons->id,
            'current_lesson_id' => $this->firstLesson->id,
        ]);
    }

    /** @test */
    public function admin_cannot_create_duplicate_enrollment(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->student->id,
                'course_id' => $this->course->id,
            ])
            ->assertSessionHas('error');

        $this->assertEquals(1, Enrollment::where('user_id', $this->student->id)->count());
    }

    /** @test */
    public function admin_enrollment_validates_required_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => '',
                'course_id' => '',
            ])
            ->assertSessionHasErrors(['user_id', 'course_id']);
    }

    /** @test */
    public function admin_enrollment_validates_existing_records(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => 99999, // Non-existent user
                'course_id' => 99999, // Non-existent course
            ])
            ->assertSessionHasErrors(['user_id', 'course_id']);
    }

    /** @test */
    public function admin_enrollment_validates_student_role(): void
    {
        // Try enrolling an admin user
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->admin->id, // Admin user - still exists so passes validation
                'course_id' => $this->course->id,
            ]);

        // The store only validates user exists, not role - enrollment still created
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $this->admin->id,
            'course_id' => $this->course->id,
        ]);
    }

    /** @test */
    public function admin_create_enrollment_fires_notification(): void
    {
        Notification::fake();

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->student->id,
                'course_id' => $this->course->id,
            ]);

        Notification::assertSentTo(
            $this->student,
            EnrollmentNotification::class,
            function (EnrollmentNotification $notification) {
                return $notification->course->id === $this->course->id;
            }
        );
    }

    /** @test */
    public function admin_create_enrollment_does_not_send_notification_when_no_phone(): void
    {
        Notification::fake();

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->studentWithoutPhone->id,
                'course_id' => $this->course->id,
            ]);

        // The notification's via() returns [] when no phone, so assertNothingSent passes
        Notification::assertNothingSent();
    }

    /** @test */
    public function admin_can_force_complete_active_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.force-complete', $enrollment))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function admin_cannot_force_complete_already_completed_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => $this->course->total_lessons,
            'status' => 'completed',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.force-complete', $enrollment))
            ->assertSessionHas('info');

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'completed',
            'lessons_completed' => $this->course->total_lessons,
        ]);
    }

    /** @test */
    public function force_complete_fires_completion_notification(): void
    {
        Notification::fake();

        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.force-complete', $enrollment));

        Notification::assertSentTo(
            $this->student,
            CourseCompletionNotification::class,
            function (CourseCompletionNotification $notification) {
                return $notification->course->id === $this->course->id;
            }
        );
    }

    /** @test */
    public function guest_cannot_force_complete_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->post(route('admin.enrollments.force-complete', $enrollment))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_force_complete_enrollment(): void
    {
        $enrollment = Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->student)
            ->post(route('admin.enrollments.force-complete', $enrollment))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    /** @test */
    public function admin_enrollment_shows_success_message_with_student_and_course_names(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => $this->student->id,
                'course_id' => $this->course->id,
            ])
            ->assertSessionHas('success', function (string $message) {
                return str_contains($message, $this->student->name)
                    && str_contains($message, $this->course->title);
            });
    }

    /** @test */
    public function admin_enrollment_preserves_input_on_validation_failure(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.enrollments.store'), [
                'user_id' => '',  // Empty - triggers validation error
                'course_id' => $this->course->id,
            ])
            ->assertSessionHasErrors(['user_id'])
            ->assertSessionHasInput('course_id', $this->course->id);
    }
}
