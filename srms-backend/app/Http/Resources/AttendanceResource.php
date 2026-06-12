<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attendance_date' => $this->attendance_date?->toDateString(),
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
            'status' => $this->status,
            'attendance_method' => $this->attendance_method,
            'remarks' => $this->remarks,
            'student' => $this->whenLoaded('registration', fn () => [
                'id' => $this->registration?->student?->id,
                'student_id' => $this->registration?->student?->student_id,
                'name' => $this->registration?->student?->user?->full_name,
                'email' => $this->registration?->student?->user?->email,
            ]),
            'course' => $this->whenLoaded('courseOffering', fn () => [
                'offering_id' => $this->courseOffering?->id,
                'code' => $this->courseOffering?->course?->code,
                'title' => $this->courseOffering?->course?->title,
                'section' => $this->courseOffering?->section,
            ]),
            'recorded_by' => $this->whenLoaded('recordedBy', fn () => [
                'id' => $this->recordedBy?->id,
                'name' => $this->recordedBy?->full_name,
            ]),
            'created_at' => $this->created_at,
        ];
    }
}
