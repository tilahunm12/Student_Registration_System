<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'instructor_id',
        'assignment',
        'quiz',
        'continuous_assessment',
        'mid_exam',
        'final_exam',
        'total_marks',
        'grade_letter',
        'grade_point',
        'remarks',
        'status',
        'submitted_at',
        'approved_by_department',
        'department_approved_at',
        'approved_by_registrar',
        'registrar_approved_at',
        'published_at',
        'locked_at',
        'rejection_reason',
    ];

    protected $casts = [
        'assignment' => 'decimal:2',
        'quiz' => 'decimal:2',
        'continuous_assessment' => 'decimal:2',
        'mid_exam' => 'decimal:2',
        'final_exam' => 'decimal:2',
        'total_marks' => 'decimal:2',
        'grade_point' => 'decimal:2',
        'submitted_at' => 'datetime',
        'department_approved_at' => 'datetime',
        'registrar_approved_at' => 'datetime',
        'published_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}
