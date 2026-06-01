<?php

namespace App\Notifications\Channels;

use App\Services\SmsService;
use Illuminate\Notifications\Notification;

class SmsChannel
{
    /**
     * Send the given notification.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        // Ensure the notification has a toSms method
        if (method_exists($notification, 'toSms')) {
            $notification->toSms($notifiable);
        }
    }
}
