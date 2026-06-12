<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'registration_id',
        'course_offering_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'status',
        'attendance_method',
        'attendance_qr_session_id',
        'recorded_by',
        'remarks',
        'ip_address',
        'device_info',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime:H:i:s',
        'check_out_time' => 'datetime:H:i:s',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function courseOffering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function qrSession(): BelongsTo
    {
        return $this->belongsTo(AttendanceQrSession::class, 'attendance_qr_session_id');
    }
}
