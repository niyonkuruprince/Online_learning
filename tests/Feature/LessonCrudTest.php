<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LessonCrudTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private User $admin;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing lessons',
            'total_lessons' => 0,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
        ]);
    }

    // --- View Tests ---

    /** @test */
    public function admin_can_view_lesson_list(): void
    {
        $this->course->lessons()->create([
            'title' => 'Lesson 1',
            'content' => 'Content 1',
            'order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.courses.lessons.index', $this->course))
            ->assertStatus(200)
            ->assertSee('Lesson 1')
            ->assertSee($this->course->title);
    }

    /** @test */
    public function admin_can_view_create_lesson_form(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.lessons.create', $this->course))
            ->assertStatus(200)
            ->assertSee('New Lesson')
            ->assertSee($this->course->title);
    }

    /** @test */
    public function admin_can_view_lesson_content(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Test Lesson',
            'content' => 'Detailed lesson content here',
            'order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.courses.lessons.show', [$this->course, $lesson]))
            ->assertStatus(200)
            ->assertSee('Test Lesson')
            ->assertSee('Detailed lesson content here');
    }

    /** @test */
    public function guest_cannot_view_lesson_pages(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Test Lesson',
            'content' => 'Content',
            'order' => 1,
        ]);

        $this->get(route('admin.courses.lessons.index', $this->course))
            ->assertRedirect(route('login'));

        $this->get(route('admin.courses.lessons.create', $this->course))
            ->assertRedirect(route('login'));

        $this->get(route('admin.courses.lessons.show', [$this->course, $lesson]))
            ->assertRedirect(route('login'));
    }

    /** @test */
    public function student_cannot_view_lesson_pages(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Test Lesson',
            'content' => 'Content',
            'order' => 1,
        ]);

        $this->actingAs($this->student)
            ->get(route('admin.courses.lessons.index', $this->course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->student)
            ->get(route('admin.courses.lessons.create', $this->course))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->student)
            ->get(route('admin.courses.lessons.show', [$this->course, $lesson]))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');
    }

    // --- Create Tests ---

    /** @test */
    public function admin_can_create_lesson(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Introduction to the Topic',
                'content' => 'This is the lesson content with detailed information.',
                'order' => 1,
            ])
            ->assertRedirect(route('admin.courses.lessons.index', $this->course))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lessons', [
            'course_id' => $this->course->id,
            'title' => 'Introduction to the Topic',
            'content' => 'This is the lesson content with detailed information.',
            'order' => 1,
        ]);
    }

    /** @test */
    public function creating_lesson_syncs_total_lessons_on_course(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Lesson 1',
                'content' => 'Content for lesson 1',
                'order' => 1,
            ]);

        $this->assertEquals(1, $this->course->fresh()->total_lessons);

        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Lesson 2',
                'content' => 'Content for lesson 2',
                'order' => 2,
            ]);

        $this->assertEquals(2, $this->course->fresh()->total_lessons);
    }

    /** @test */
    public function admin_can_create_lesson_with_video_url(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Video Lesson',
                'content' => 'Watch this video',
                'order' => 1,
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lessons', [
            'course_id' => $this->course->id,
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
        ]);
    }

    /** @test */
    public function admin_can_create_lesson_with_attachments(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Lesson with Files',
                'content' => 'Has attachments',
                'order' => 1,
                'attachments' => [
                    'https://example.com/document.pdf',
                    'https://example.com/slides.pptx',
                ],
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lessons', [
            'course_id' => $this->course->id,
        ]);

        $lesson = $this->course->lessons()->first();
        $this->assertCount(2, $lesson->attachments);
        $this->assertEquals('https://example.com/document.pdf', $lesson->attachments[0]);
        $this->assertEquals('https://example.com/slides.pptx', $lesson->attachments[1]);
    }

    /** @test */
    public function admin_can_create_multiple_lessons_in_order(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'First Lesson',
                'content' => 'Introduction',
                'order' => 1,
            ]);

        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Second Lesson',
                'content' => 'Advanced topics',
                'order' => 2,
            ]);

        $lessons = $this->course->lessons()->orderBy('order')->get();
        $this->assertCount(2, $lessons);
        $this->assertEquals('First Lesson', $lessons[0]->title);
        $this->assertEquals('Second Lesson', $lessons[1]->title);
    }

    // --- Edit & Update Tests ---

    /** @test */
    public function admin_can_view_edit_lesson_form(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Editable Lesson',
            'content' => 'Will be edited',
            'order' => 1,
        ]);

        // With shallow binding, edit uses only the lesson parameter
        $this->actingAs($this->admin)
            ->get(route('admin.lessons.edit', $lesson))
            ->assertStatus(200)
            ->assertSee('Edit Lesson')
            ->assertSee('Editable Lesson')
            ->assertSee('Will be edited');
    }

    /** @test */
    public function admin_can_update_lesson(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Original Title',
            'content' => 'Original content',
            'order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.lessons.update', $lesson), [
                'title' => 'Updated Title',
                'content' => 'Updated content with more details',
                'order' => 2,
            ])
            ->assertRedirect(route('admin.courses.lessons.index', $this->course))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('lessons', [
            'id' => $lesson->id,
            'title' => 'Updated Title',
            'content' => 'Updated content with more details',
            'order' => 2,
        ]);
    }

    /** @test */
    public function admin_can_update_lesson_video_and_attachments(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Multimedia Lesson',
            'content' => 'Original',
            'video_url' => null,
            'attachments' => null,
            'order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.lessons.update', $lesson), [
                'title' => 'Multimedia Lesson',
                'content' => 'Updated with media',
                'order' => 1,
                'video_url' => 'https://www.youtube.com/embed/test123',
                'attachments' => ['https://example.com/file.pdf'],
            ])
            ->assertSessionHas('success');

        $lesson->refresh();
        $this->assertEquals('https://www.youtube.com/embed/test123', $lesson->video_url);
        $this->assertCount(1, $lesson->attachments);
        $this->assertEquals('https://example.com/file.pdf', $lesson->attachments[0]);
    }

    // --- Delete Tests ---

    /** @test */
    public function admin_can_delete_lesson(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Delete Me',
            'content' => 'To be deleted',
            'order' => 1,
        ]);

        // Sync the total_lessons count
        $this->course->update(['total_lessons' => 1]);

        // With shallow binding, destroy uses only the lesson parameter
        $this->actingAs($this->admin)
            ->delete(route('admin.lessons.destroy', $lesson))
            ->assertRedirect(route('admin.courses.lessons.index', $this->course))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
    }

    /** @test */
    public function deleting_lesson_syncs_total_lessons_on_course(): void
    {
        $lesson1 = $this->course->lessons()->create([
            'title' => 'Lesson 1',
            'content' => 'Content',
            'order' => 1,
        ]);

        $this->course->lessons()->create([
            'title' => 'Lesson 2',
            'content' => 'Content',
            'order' => 2,
        ]);

        $this->course->update(['total_lessons' => 2]);

        // With shallow binding, destroy uses only the lesson parameter
        $this->actingAs($this->admin)
            ->delete(route('admin.lessons.destroy', $lesson1));

        $this->assertEquals(1, $this->course->fresh()->total_lessons);
    }

    /** @test */
    public function deleting_lesson_reorders_remaining_lessons(): void
    {
        $lesson1 = $this->course->lessons()->create([
            'title' => 'First Lesson',
            'content' => 'Content',
            'order' => 1,
        ]);

        $lesson2 = $this->course->lessons()->create([
            'title' => 'Second Lesson',
            'content' => 'Content',
            'order' => 2,
        ]);

        $lesson3 = $this->course->lessons()->create([
            'title' => 'Third Lesson',
            'content' => 'Content',
            'order' => 3,
        ]);

        $this->course->update(['total_lessons' => 3]);

        // Delete the first lesson using shallow binding
        $this->actingAs($this->admin)
            ->delete(route('admin.lessons.destroy', $lesson1));

        // Remaining lessons should be re-ordered starting from 1
        $remainingLessons = $this->course->lessons()->orderBy('order')->get();
        $this->assertCount(2, $remainingLessons);
        $this->assertEquals(1, $remainingLessons[0]->order);
        $this->assertEquals('Second Lesson', $remainingLessons[0]->title);
        $this->assertEquals(2, $remainingLessons[1]->order);
        $this->assertEquals('Third Lesson', $remainingLessons[1]->title);
    }

    /** @test */
    public function deleting_middle_lesson_reorders_sequentially(): void
    {
        $this->course->lessons()->create(['title' => 'Lesson A', 'content' => 'A', 'order' => 1]);
        $middle = $this->course->lessons()->create(['title' => 'Lesson B', 'content' => 'B', 'order' => 2]);
        $this->course->lessons()->create(['title' => 'Lesson C', 'content' => 'C', 'order' => 3]);
        $this->course->update(['total_lessons' => 3]);

        // Delete the middle lesson (order=2) using shallow binding
        $this->actingAs($this->admin)
            ->delete(route('admin.lessons.destroy', $middle));

        $remaining = $this->course->lessons()->orderBy('order')->get();
        $this->assertCount(2, $remaining);
        $this->assertEquals(1, $remaining[0]->order);
        $this->assertEquals('Lesson A', $remaining[0]->title);
        $this->assertEquals(2, $remaining[1]->order);
        $this->assertEquals('Lesson C', $remaining[1]->title);
    }

    /** @test */
    public function student_cannot_delete_lesson(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Protected Lesson',
            'content' => 'Cannot delete',
            'order' => 1,
        ]);

        // With shallow binding, destroy uses only the lesson parameter
        $this->actingAs($this->student)
            ->delete(route('admin.lessons.destroy', $lesson))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('lessons', ['id' => $lesson->id]);
    }

    // --- Validation Tests ---

    /** @test */
    public function lesson_creation_validates_required_fields(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => '',
                'content' => '',
                'order' => '',
            ])
            ->assertSessionHasErrors(['title', 'content', 'order']);
    }

    /** @test */
    public function lesson_creation_validates_order_is_positive(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Bad Order Lesson',
                'content' => 'Content',
                'order' => 0, // Must be >= 1
            ])
            ->assertSessionHasErrors(['order']);
    }

    /** @test */
    public function lesson_creation_validates_video_url_format(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Invalid URL Lesson',
                'content' => 'Content',
                'order' => 1,
                'video_url' => 'not-a-valid-url',
            ])
            ->assertSessionHasErrors(['video_url']);
    }

    /** @test */
    public function lesson_creation_validates_attachment_urls(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => 'Bad Attachments',
                'content' => 'Content',
                'order' => 1,
                'attachments' => ['not-a-url'],
            ])
            ->assertSessionHasErrors(['attachments.0']);
    }

    /** @test */
    public function lesson_creation_validates_title_max_length(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.lessons.store', $this->course), [
                'title' => str_repeat('a', 256), // Exceeds max:255
                'content' => 'Content',
                'order' => 1,
            ])
            ->assertSessionHasErrors(['title']);
    }

    /** @test */
    public function lesson_update_validates_required_fields(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'Test',
            'content' => 'Test content',
            'order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.lessons.update', $lesson), [
                'title' => '',
                'content' => '',
                'order' => '',
            ])
            ->assertSessionHasErrors(['title', 'content', 'order']);
    }

    // --- Lesson with same course next/previous ---

    /** @test */
    public function lesson_knows_its_next_and_previous(): void
    {
        $first = $this->course->lessons()->create([
            'title' => 'First', 'content' => 'A', 'order' => 1,
        ]);
        $second = $this->course->lessons()->create([
            'title' => 'Second', 'content' => 'B', 'order' => 2,
        ]);
        $third = $this->course->lessons()->create([
            'title' => 'Third', 'content' => 'C', 'order' => 3,
        ]);

        $this->assertNull($first->previous());
        $this->assertEquals($second->id, $first->next()->id);
        $this->assertEquals($first->id, $second->previous()->id);
        $this->assertEquals($third->id, $second->next()->id);
        $this->assertEquals($second->id, $third->previous()->id);
        $this->assertNull($third->next());
    }

    /** @test */
    public function lesson_content_as_html_renders_line_breaks(): void
    {
        $lesson = $this->course->lessons()->create([
            'title' => 'HTML Test',
            'content' => "Line 1\nLine 2\n\nLine 4",
            'order' => 1,
        ]);

        $html = $lesson->contentAsHtml();
        $this->assertStringContainsString('Line 1<br />', $html);
        $this->assertStringContainsString('Line 2<br />', $html);
        $this->assertStringContainsString('Line 4', $html);
    }
}
