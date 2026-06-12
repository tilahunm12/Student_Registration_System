<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseOffering extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'semester_id',
        'course_id',
        'instructor_id',
        'section',
        'room',
        'max_students',
        'enrolled_students',
        'class_days',
        'start_time',
        'end_time',
        'delivery_mode',
        'status',
        'registration_open',
    ];

    protected $casts = [
        'registration_open' => 'boolean',
        'start_time' => 'time',
        'end_time' => 'time',
    ];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function attendanceQrSessions(): HasMany
    {
        return $this->hasMany(AttendanceQrSession::class);
    }

    public function isFull(): bool
    {
        return $this->enrolled_students >= $this->max_students;
    }

    public function hasSpots(): bool
    {
        return ! $this->isFull();
    }

    public function getAvailableSpots(): int
    {
        return max(0, $this->max_students - $this->enrolled_students);
    }
}
