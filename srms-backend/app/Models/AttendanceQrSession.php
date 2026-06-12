<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceQrSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_offering_id',
        'generated_by',
        'attendance_date',
        'token_hash',
        'expires_at',
        'is_active',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function courseOffering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class);
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(Attendance::class, 'attendance_qr_session_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
