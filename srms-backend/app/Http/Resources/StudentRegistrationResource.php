<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class StudentRegistrationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'date_of_birth' => optional($this->date_of_birth)->toDateString(),
            'department' => [
                'id' => $this->department->id,
                'name' => $this->department->name,
                'code' => $this->department->code,
            ],
            'program' => [
                'id' => $this->program->id,
                'name' => $this->program->name,
                'code' => $this->program->code,
                'degree_level' => $this->program->degree_level,
            ],
            'status' => $this->status,
            'student_id' => $this->student_id,
            'rejection_reason' => $this->rejection_reason,
            'approved_by' => $this->whenLoaded('approvedBy', function () {
                return [
                    'id' => $this->approvedBy->id,
                    'full_name' => $this->approvedBy->full_name,
                    'email' => $this->approvedBy->email,
                ];
            }),
            'approved_at' => optional($this->approved_at)->toDateTimeString(),
            'profile_photo_url' => $this->profile_photo_url,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
