<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\GradeResource;

class RegistrationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'registration_date' => $this->registration_date->toDateString(),
            'status' => $this->status,
            'approval_status' => $this->approval_status,
            'final_grade' => $this->final_grade,
            'dropped_at' => optional($this->dropped_at)->toDateTimeString(),
            'approved_at' => optional($this->approved_at)->toDateTimeString(),
            'rejection_reason' => $this->rejection_reason,
            'courseOffering' => new CourseOfferingResource($this->whenLoaded('courseOffering')),
            'course' => [
                'id' => $this->courseOffering->course->id,
                'code' => $this->courseOffering->course->code,
                'title' => $this->courseOffering->course->title,
                'credit_hours' => $this->courseOffering->course->credit_hours,
            ],
            'instructor' => $this->whenLoaded('courseOffering.instructor', function () {
                return [
                    'id' => $this->courseOffering->instructor->id,
                    'name' => $this->courseOffering->instructor->user->full_name,
                ];
            }),
            'grade' => $this->whenLoaded('grade', function () {
                return new GradeResource($this->grade);
            }),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}


