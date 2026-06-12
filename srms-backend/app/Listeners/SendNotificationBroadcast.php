<?php

namespace App\Listeners;

use App\Events\NotificationCreated;

class SendNotificationBroadcast
{
    public function handle(NotificationCreated $event): void
    {
        // Broadcasting is intentionally prepared here for Laravel Echo/Reverb/Pusher.
        // The API currently uses efficient polling, so no external broadcaster is required.
    }
}
