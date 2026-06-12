<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\NotificationService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('notifications:publish-announcements', function (NotificationService $notifications) {
    $count = $notifications->publishDueAnnouncements();
    $this->info("Published announcement notifications: {$count}");
})->purpose('Send notifications for scheduled announcements whose publish time has arrived');
