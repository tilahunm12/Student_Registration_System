<?php

namespace App\Listeners;

use App\Events\AttendanceMarked;

class SendAttendanceBroadcast
{
    public function handle(AttendanceMarked $event): void
    {
        // Prepared for future Laravel Echo/Reverb attendance updates.
        // Current implementation returns polling-friendly API responses.
    }
}
