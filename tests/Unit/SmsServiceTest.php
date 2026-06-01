<?php

namespace Tests\Unit;

use App\Services\SmsService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SmsServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Ensure no real API key is set so SmsService uses logging mode
        Config::set('services.africastalking.api_key', '');
        Config::set('services.africastalking.sandbox', true);
    }

    /** @test */
    public function it_logs_sms_when_no_api_key_is_configured(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(fn ($message, $context) =>
                str_contains($message, 'SMS queued') &&
                ($context['to'] ?? '') === '+250788123456' &&
                str_contains($context['message'] ?? '', 'test message')
            );

        $service = app(SmsService::class);
        $result = $service->send('+250788123456', 'test message');

        $this->assertTrue($result);
    }

    /** @test */
    public function it_normalizes_rwandan_phone_formats(): void
    {
        Log::shouldReceive('info')
            ->times(4)
            ->withArgs(fn ($message) => str_contains($message, 'SMS queued'));

        $service = app(SmsService::class);

        $formats = [
            '+250788123456',  // Already international
            '0788123456',     // Local with leading 0
            '788123456',      // Local without leading 0
            '00250788123456', // International with 00 prefix
        ];

        foreach ($formats as $format) {
            $result = $service->send($format, 'Phone format test');
            $this->assertTrue($result);
        }
    }

    /** @test */
    public function it_returns_false_for_invalid_phone_numbers(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'Could not normalize phone number'));
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'invalid phone number'));

        $service = app(SmsService::class);
        $result = $service->send('invalid-phone', 'test');

        $this->assertFalse($result);
    }

    /** @test */
    public function it_returns_false_for_empty_phone_numbers(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'Could not normalize phone number'));
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'invalid phone number'));

        $service = app(SmsService::class);
        $result = $service->send('', 'test');

        $this->assertFalse($result);
    }

    /** @test */
    public function it_formats_enrollment_confirmation_message(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $context) {
                $msg = $context['message'] ?? '';
                return str_contains($msg, 'Alice') &&
                       str_contains($msg, 'Web Development') &&
                       str_contains($msg, 'enrolled');
            });

        $service = app(SmsService::class);
        $result = $service->sendEnrollmentConfirmation(
            '+250788123456',
            'Alice',
            'Web Development'
        );

        $this->assertTrue($result);
    }

    /** @test */
    public function it_formats_course_completion_message(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(function ($message, $context) {
                $msg = $context['message'] ?? '';
                return str_contains($msg, 'CONGRATULATIONS') &&
                       str_contains($msg, 'Bob') &&
                       str_contains($msg, 'Data Science') &&
                       str_contains($msg, 'certificate');
            });

        $service = app(SmsService::class);
        $result = $service->sendCourseCompletion(
            '+250788123456',
            'Bob',
            'Data Science'
        );

        $this->assertTrue($result);
    }

    /** @test */
    public function it_normalizes_phone_with_spaces_and_dashes(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(fn ($message, $context) =>
                ($context['to'] ?? '') === '+250788123456'
            );

        $service = app(SmsService::class);
        $result = $service->send('+250 788 123 456', 'Spaces test');

        $this->assertTrue($result);
    }

    /** @test */
    public function it_returns_false_when_phone_cannot_be_normalized(): void
    {
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'Could not normalize'));
        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn ($message) => str_contains($message, 'invalid phone number'));

        $service = app(SmsService::class);
        $result = $service->send('not-a-phone', 'test');

        $this->assertFalse($result);
    }

    /** @test */
    public function it_reuses_same_instance_when_resolved_from_container(): void
    {
        $service1 = app(SmsService::class);
        $service2 = app(SmsService::class);

        $this->assertSame($service1, $service2);
    }
}
