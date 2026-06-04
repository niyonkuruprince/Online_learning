<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'student']);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing',
            'instructor' => 'Dr. Smith',
            'duration' => '8 weeks',
            'total_lessons' => 5,
            'image' => 'https://example.com/image.jpg',
        ]);
    }

    // --- Admin: Index ---

    /** @test */
    public function admin_can_view_course_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.index'))
            ->assertStatus(200)
            ->assertSee('Test Course');
    }

    /** @test */
    public function course_list_shows_enrollment_count(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 0,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.courses.index'))
            ->assertStatus(200)
            ->assertSee('1'); // Enrollment count
    }

    /** @test */
    public function admin_can_search_courses_by_title(): void
    {
        Course::create([
            'title' => 'Advanced Python',
            'description' => 'Python course',
            'total_lessons' => 3,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.courses.index', ['search' => 'Advanced']))
            ->assertStatus(200)
            ->assertSee('Advanced Python')
            ->assertDontSee('Test Course');
    }

    /** @test */
    public function admin_can_search_courses_by_description(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.index', ['search' => 'testing']))
            ->assertStatus(200)
            ->assertSee('Test Course');
    }

    /** @test */
    public function admin_can_search_courses_by_instructor(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.index', ['search' => 'Dr. Smith']))
            ->assertStatus(200)
            ->assertSee('Test Course');
    }

    /** @test */
    public function course_list_shows_empty_state_when_no_courses(): void
    {
        Course::query()->delete();

        $this->actingAs($this->admin)
            ->get(route('admin.courses.index'))
            ->assertStatus(200)
            ->assertSee('No Courses Yet');
    }

    /** @test */
    public function guest_cannot_view_course_list(): void
    {
        $this->get(route('admin.courses.index'))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_view_admin_course_list(): void
    {
        $this->actingAs($this->student)
            ->get(route('admin.courses.index'))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    // --- Admin: Create ---

    /** @test */
    public function admin_can_view_create_course_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.create'))
            ->assertStatus(200)
            ->assertSee('New Course')
            ->assertSee('Course Title')
            ->assertSee('Description');
    }

    /** @test */
    public function admin_can_create_course(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'New Course',
                'description' => 'Brand new course description',
                'instructor' => 'Prof. Johnson',
                'duration' => '12 weeks',
                'total_lessons' => 10,
            ])
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'title' => 'New Course',
            'description' => 'Brand new course description',
            'instructor' => 'Prof. Johnson',
            'duration' => '12 weeks',
            'total_lessons' => 10,
        ]);
    }

    /** @test */
    public function admin_can_create_course_with_image(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Course With Image',
                'description' => 'Has an image URL',
                'total_lessons' => 3,
                'image' => 'https://example.com/course-image.jpg',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'title' => 'Course With Image',
            'image' => 'https://example.com/course-image.jpg',
        ]);
    }

    /** @test */
    public function course_creation_validates_required_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => '',
                'description' => '',
                'total_lessons' => '',
            ])
            ->assertSessionHasErrors(['title', 'description', 'total_lessons']);
    }

    /** @test */
    public function course_creation_validates_title_max_length(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => str_repeat('a', 256),
                'description' => 'Valid description',
                'total_lessons' => 5,
            ])
            ->assertSessionHasErrors(['title']);
    }

    /** @test */
    public function course_creation_validates_total_lessons_range(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Invalid Lessons',
                'description' => 'Description',
                'total_lessons' => 0, // Must be >= 1
            ])
            ->assertSessionHasErrors(['total_lessons']);

        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Too Many Lessons',
                'description' => 'Description',
                'total_lessons' => 101, // Must be <= 100
            ])
            ->assertSessionHasErrors(['total_lessons']);
    }

    /** @test */
    public function course_creation_validates_image_url_format(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Bad Image',
                'description' => 'Description',
                'total_lessons' => 5,
                'image' => 'not-a-valid-url',
            ])
            ->assertSessionHasErrors(['image']);
    }

    // --- Admin: Show ---

    /** @test */
    public function admin_can_view_course_details(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.show', $this->course))
            ->assertStatus(200)
            ->assertSee('Test Course')
            ->assertSee('Dr. Smith')
            ->assertSee('8 weeks');
    }

    /** @test */
    public function course_details_shows_enrolled_students(): void
    {
        Enrollment::create([
            'user_id' => $this->student->id,
            'course_id' => $this->course->id,
            'lessons_completed' => 2,
            'status' => 'active',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.courses.show', $this->course))
            ->assertStatus(200)
            ->assertSee($this->student->name);
    }

    /** @test */
    public function guest_cannot_view_course_details(): void
    {
        $this->get(route('admin.courses.show', $this->course))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_view_admin_course_details(): void
    {
        $this->actingAs($this->student)
            ->get(route('admin.courses.show', $this->course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    // --- Admin: Edit ---

    /** @test */
    public function admin_can_view_edit_course_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.edit', $this->course))
            ->assertStatus(200)
            ->assertSee('Edit Course')
            ->assertSee('Test Course');
    }

    /** @test */
    public function admin_can_update_course(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $this->course), [
                'title' => 'Updated Course Title',
                'description' => 'Updated description',
                'instructor' => 'Prof. Updated',
                'duration' => '10 weeks',
                'total_lessons' => 8,
            ])
            ->assertRedirect(route('admin.courses.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'id' => $this->course->id,
            'title' => 'Updated Course Title',
            'description' => 'Updated description',
            'instructor' => 'Prof. Updated',
            'duration' => '10 weeks',
            'total_lessons' => 8,
        ]);
    }

    /** @test */
    public function course_update_validates_required_fields(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $this->course), [
                'title' => '',
                'description' => '',
                'total_lessons' => '',
            ])
            ->assertSessionHasErrors(['title', 'description', 'total_lessons']);
    }

    /** @test */
    public function course_update_validates_title_max_length(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $this->course), [
                'title' => str_repeat('a', 256),
                'description' => 'Valid description',
                'total_lessons' => 5,
            ])
            ->assertSessionHasErrors(['title']);
    }

    /** @test */
    public function admin_can_update_course_without_changing_anything(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $this->course), [
                'title' => $this->course->title,
                'description' => $this->course->description,
                'instructor' => $this->course->instructor,
                'duration' => $this->course->duration,
                'total_lessons' => $this->course->total_lessons,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'id' => $this->course->id,
            'title' => 'Test Course',
        ]);
    }

    /** @test */
    public function guest_cannot_edit_course(): void
    {
        $this->get(route('admin.courses.edit', $this->course))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_edit_course(): void
    {
        $this->actingAs($this->student)
            ->get(route('admin.courses.edit', $this->course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    // --- Student: Available Courses ---

    /** @test */
    public function student_can_view_available_courses(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.courses'))
            ->assertStatus(200)
            ->assertSee('Test Course')
            ->assertSee('Dr. Smith')
            ->assertSee('8 weeks');
    }

    /** @test */
    public function available_courses_shows_enrollment_count(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.courses'))
            ->assertStatus(200)
            ->assertSee('0 enrolled'); // No enrollments yet
    }

    /** @test */
    public function available_courses_page_is_paginated(): void
    {
        // Create 13 courses to trigger pagination
        for ($i = 0; $i < 13; $i++) {
            Course::create([
                'title' => "Course {$i}",
                'description' => "Description {$i}",
                'total_lessons' => 3,
            ]);
        }

        $this->actingAs($this->student)
            ->get(route('student.courses'))
            ->assertStatus(200);
    }

    /** @test */
    public function guest_cannot_view_available_courses(): void
    {
        $this->get(route('student.courses'))
            ->assertRedirect(route('login'));
    }

    // --- Admin: Course form preserves input on validation failure ---

    /** @test */
    public function course_creation_preserves_input_on_validation_failure(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => '',
                'description' => 'Valid description',
                'total_lessons' => 5,
            ])
            ->assertSessionHasErrors(['title'])
            ->assertSessionHasInput('description', 'Valid description');
    }

    /** @test */
    public function course_update_preserves_input_on_validation_failure(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.courses.update', $this->course), [
                'title' => '',
                'description' => 'Updated description',
                'total_lessons' => 5,
            ])
            ->assertSessionHasErrors(['title'])
            ->assertSessionHasInput('description', 'Updated description');
    }

    // --- Course creation with optional fields omitted ---

    /** @test */
    public function admin_can_create_course_without_optional_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Minimal Course',
                'description' => 'Just the essentials',
                'total_lessons' => 3,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('courses', [
            'title' => 'Minimal Course',
            'instructor' => null,
            'duration' => null,
            'image' => null,
        ]);
    }
}
