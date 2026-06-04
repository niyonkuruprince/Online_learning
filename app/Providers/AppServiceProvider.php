<?php

namespace App\Providers;

use App\Notifications\Channels\SmsChannel;
use App\Services\SmsService;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register SmsService as singleton to reuse API client instances
        $this->app->singleton(SmsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register SMS notification channel
        Notification::resolved(function (ChannelManager $manager) {
            $manager->extend('sms', function () {
                return $this->app->make(SmsChannel::class);
            });
        });
    }
}
