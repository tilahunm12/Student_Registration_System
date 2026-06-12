<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceQrSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attendance_date' => $this->attendance_date?->toDateString(),
            'expires_at' => $this->expires_at,
            'is_active' => (bool) $this->is_active,
            'course' => $this->whenLoaded('courseOffering', fn () => [
                'offering_id' => $this->courseOffering?->id,
                'code' => $this->courseOffering?->course?->code,
                'title' => $this->courseOffering?->course?->title,
                'section' => $this->courseOffering?->section,
            ]),
            'generated_by' => $this->whenLoaded('generatedBy', fn () => [
                'id' => $this->generatedBy?->id,
                'name' => $this->generatedBy?->full_name,
            ]),
            'scans' => $this->whenCounted('attendanceRecords'),
            'created_at' => $this->created_at,
        ];
    }
}
