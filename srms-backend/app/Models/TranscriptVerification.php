<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranscriptVerification extends Model
{
    protected $fillable = [
        'student_id',
        'verification_token',
        'document_type',
        'pdf_path',
        'qr_code',
        'status',
        'verified_at',
        'scan_count',
        'expires_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && !$this->isExpired();
    }

    public function recordScan(): void
    {
        $this->increment('scan_count');
        $this->update(['verified_at' => now()]);
    }
}
