<?php

namespace App\Providers;

use App\Events\NotificationCreated;
use App\Events\AttendanceMarked;
use App\Listeners\SendAttendanceBroadcast;
use App\Listeners\SendNotificationBroadcast;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Fix: "Specified key was too long" on MySQL < 5.7.7 with utf8mb4.
     * VARCHAR(191) × 4 bytes = 764 bytes, safely under the 767-byte InnoDB limit.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Event::listen(NotificationCreated::class, SendNotificationBroadcast::class);
        Event::listen(AttendanceMarked::class, SendAttendanceBroadcast::class);
    }
}
