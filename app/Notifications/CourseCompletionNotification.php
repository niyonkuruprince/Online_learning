<?php

namespace App\Notifications;

use App\Models\Course;
use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class CourseCompletionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Course $course,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Only send SMS if the user has a phone number
        return ! empty($notifiable->phone) ? ['sms'] : [];
    }

    /**
     * Send the notification via SMS.
     */
    public function toSms(object $notifiable): void
    {
        $sms = app(SmsService::class);

        $sms->sendCourseCompletion(
            $notifiable->phone,
            $notifiable->name,
            $this->course->title
        );
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'course_id' => $this->course->id,
            'course_title' => $this->course->title,
            'type' => 'course_completion',
        ];
    }
}
