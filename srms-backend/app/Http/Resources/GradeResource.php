<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GradeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'registration_id' => $this->registration_id,
            'instructor' => $this->whenLoaded('instructor', function () {
                return [
                    'id' => $this->instructor->id,
                    'name' => $this->instructor->user->full_name,
                ];
            }),
            'assignment' => $this->assignment,
            'quiz' => $this->quiz,
            'continuous_assessment' => $this->continuous_assessment,
            'mid_exam' => $this->mid_exam,
            'final_exam' => $this->final_exam,
            'total_marks' => $this->total_marks,
            'grade_letter' => $this->grade_letter,
            'grade_point' => $this->grade_point,
            'remarks' => $this->remarks,
            'status' => $this->status,
            'submitted_at' => optional($this->submitted_at)->toDateTimeString(),
            'department_approved_at' => optional($this->department_approved_at)->toDateTimeString(),
            'registrar_approved_at' => optional($this->registrar_approved_at)->toDateTimeString(),
            'published_at' => optional($this->published_at)->toDateTimeString(),
            'locked_at' => optional($this->locked_at)->toDateTimeString(),
            'rejection_reason' => $this->rejection_reason,
            'registration' => new RegistrationResource($this->whenLoaded('registration')),
            'created_at' => optional($this->created_at)->toDateTimeString(),
            'updated_at' => optional($this->updated_at)->toDateTimeString(),
        ];
    }
}
