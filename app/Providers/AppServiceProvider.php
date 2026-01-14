<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\Fcm\FcmNotificationHandlerInterface;
use App\Services\FcmNotificationService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            FcmNotificationHandlerInterface::class,
            FcmNotificationService::class
        );
    }

    public function boot(): void {}
}
