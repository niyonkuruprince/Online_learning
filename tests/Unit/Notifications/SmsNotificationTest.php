<?php

namespace Tests\Unit\Notifications;

use App\Models\Course;
use App\Models\User;
use App\Notifications\CourseCompletionNotification;
use App\Notifications\EnrollmentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmsNotificationTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private User $userWithPhone;
    private User $userWithoutPhone;

    protected function setUp(): void
    {
        parent::setUp();

        // Use create() instead of factory() since Course doesn't use HasFactory trait
        $this->course = Course::create([
            'title' => 'Test Course',
            'description' => 'A course for testing notifications',
            'total_lessons' => 5,
        ]);

        $this->userWithPhone = User::factory()->create([
            'phone' => '+250788123456',
            'role' => 'student',
        ]);

        $this->userWithoutPhone = User::factory()->create([
            'phone' => null,
            'role' => 'student',
        ]);
    }

    /** @test */
    public function enrollment_notification_sends_via_sms_when_user_has_phone(): void
    {
        $notification = new EnrollmentNotification($this->course);

        $channels = $notification->via($this->userWithPhone);

        $this->assertContains('sms', $channels);
    }

    /** @test */
    public function enrollment_notification_does_not_send_when_user_has_no_phone(): void
    {
        $notification = new EnrollmentNotification($this->course);

        $channels = $notification->via($this->userWithoutPhone);

        $this->assertEmpty($channels);
    }

    /** @test */
    public function completion_notification_sends_via_sms_when_user_has_phone(): void
    {
        $notification = new CourseCompletionNotification($this->course);

        $channels = $notification->via($this->userWithPhone);

        $this->assertContains('sms', $channels);
    }

    /** @test */
    public function completion_notification_does_not_send_when_user_has_no_phone(): void
    {
        $notification = new CourseCompletionNotification($this->course);

        $channels = $notification->via($this->userWithoutPhone);

        $this->assertEmpty($channels);
    }

    /** @test */
    public function enrollment_notification_has_correct_array_structure(): void
    {
        $notification = new EnrollmentNotification($this->course);
        $data = $notification->toArray($this->userWithPhone);

        $this->assertEquals($this->course->id, $data['course_id']);
        $this->assertEquals($this->course->title, $data['course_title']);
        $this->assertEquals('enrollment', $data['type']);
    }

    /** @test */
    public function completion_notification_has_correct_array_structure(): void
    {
        $notification = new CourseCompletionNotification($this->course);
        $data = $notification->toArray($this->userWithPhone);

        $this->assertEquals($this->course->id, $data['course_id']);
        $this->assertEquals($this->course->title, $data['course_title']);
        $this->assertEquals('course_completion', $data['type']);
    }

    /** @test */
    public function enrollment_notification_stores_course_reference(): void
    {
        $notification = new EnrollmentNotification($this->course);

        $this->assertSame($this->course, $notification->course);
    }

    /** @test */
    public function completion_notification_stores_course_reference(): void
    {
        $notification = new CourseCompletionNotification($this->course);

        $this->assertSame($this->course, $notification->course);
    }
}
