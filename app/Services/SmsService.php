<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected ?AfricasTalking $client = null;
    protected bool $enabled = false;
    protected string $senderId;

    public function __construct()
    {
        $this->senderId = config('services.africastalking.sender_id', '');
        $apiKey = config('services.africastalking.api_key', '');

        // Only initialize the SDK if we have credentials
        if (! empty($apiKey)) {
            try {
                $this->client = new AfricasTalking(
                    config('services.africastalking.username', 'sandbox'),
                    $apiKey
                );
                $this->enabled = true;
            } catch (\Exception $e) {
                Log::warning('Africa\'s Talking SDK initialization failed: ' . $e->getMessage());
            }
        }
    }

    /**
     * Send an SMS to a single recipient.
     *
     * @param string $phoneNumber International format, e.g. +2507XXXXXXXX
     * @param string $message The message text
     * @return bool Whether the SMS was queued/sent successfully
     */
    public function send(string $phoneNumber, string $message): bool
    {
        // Normalize the phone number
        $phoneNumber = $this->normalizePhoneNumber($phoneNumber);

        if (empty($phoneNumber)) {
            Log::warning('SMS not sent: invalid phone number');
            return false;
        }

        // If SMS is not configured, log the message instead of sending
        if (! $this->enabled || ! $this->client) {
            Log::info('[SMS Service] SMS queued (logging mode - no API key configured)', [
                'to' => $phoneNumber,
                'message' => $message,
            ]);
            return true;
        }

        try {
            $sms = $this->client->sms();

            $payload = [
                'to' => [$phoneNumber],
                'message' => $message,
            ];

            // Add sender ID if configured
            if (! empty($this->senderId)) {
                $payload['from'] = $this->senderId;
            }

            $result = $sms->send($payload);

            $this->logResult($result, $phoneNumber, $message);

            // Check if the SMS was sent successfully
            if (isset($result['status']) && $result['status'] === 'success') {
                return true;
            }

            // Alternative response format check
            if (isset($result['data']->SMSMessageData->Recipients[0]->status)) {
                $status = $result['data']->SMSMessageData->Recipients[0]->status;
                return strtoupper($status) === 'SUCCESS';
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Failed to send SMS via Africa\'s Talking: ' . $e->getMessage(), [
                'to' => $phoneNumber,
                'exception' => $e,
            ]);
            return false;
        }
    }

    /**
     * Send an enrollment confirmation SMS.
     */
    public function sendEnrollmentConfirmation(string $phoneNumber, string $studentName, string $courseTitle): bool
    {
        $message = "Hello {$studentName},\n\n"
                 . "You have successfully enrolled in \"{$courseTitle}\" at Kicukiro Online Learning Management System.\n\n"
                 . "Course Access: Log in to your dashboard to start learning.\n\n"
                 . "Total Lessons: Check the course page for details.\n\n"
                 . "Happy learning! 📚\n"
                 . "- Kicukiro LMS Team";

        return $this->send($phoneNumber, $message);
    }

    /**
     * Send a course completion congratulatory SMS.
     */
    public function sendCourseCompletion(string $phoneNumber, string $studentName, string $courseTitle): bool
    {
        $message = "🎉 CONGRATULATIONS {$studentName}! 🎉\n\n"
                 . "You have successfully completed \"{$courseTitle}\"!\n\n"
                 . "Your certificate is now available in your dashboard. You can view, print, or share it with potential employers.\n\n"
                 . "Your certificate includes a unique verification hash that employers can use to authenticate your achievement.\n\n"
                 . "Keep up the great work! 🌟\n"
                 . "- Kicukiro LMS Team";

        return $this->send($phoneNumber, $message);
    }

    /**
     * Normalize phone number to international format.
     */
    protected function normalizePhoneNumber(string $phone): string
    {
        // Remove any spaces, dashes, or parentheses
        $phone = preg_replace('/[\s\-\(\)]+/', '', $phone);

        // If starts with 07 (Rwanda local format), convert to +2507
        if (preg_match('/^07\d{8}$/', $phone)) {
            return '+250' . substr($phone, 1);
        }

        // If starts with 7 (without leading zero), add +250
        if (preg_match('/^7\d{8}$/', $phone)) {
            return '+250' . $phone;
        }

        // If starts with +2507, it's already in correct format
        if (preg_match('/^\+2507\d{8}$/', $phone)) {
            return $phone;
        }

        // If it starts with 00250, convert to +250
        if (preg_match('/^002507\d{8}$/', $phone)) {
            return '+' . substr($phone, 2);
        }

        // Return as-is if it's an international format we don't recognize
        if (str_starts_with($phone, '+')) {
            return $phone;
        }

        // If we can't normalize, log and return empty
        Log::warning('Could not normalize phone number', ['original' => $phone]);
        return '';
    }

    /**
     * Log the Africa's Talking API result.
     */
    protected function logResult($result, string $phoneNumber, string $message): void
    {
        if (isset($result['data'])) {
            $data = $result['data'];
            $recipients = $data->SMSMessageData->Recipients ?? [];
            foreach ($recipients as $recipient) {
                Log::info('SMS sent via Africa\'s Talking', [
                    'to' => $recipient->number ?? $phoneNumber,
                    'status' => $recipient->status ?? 'unknown',
                    'cost' => $recipient->cost ?? 'N/A',
                    'messageId' => $recipient->messageId ?? 'N/A',
                ]);
            }
        } else {
            Log::info('SMS API response', ['response' => json_encode($result)]);
        }
    }
}
