<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseOfferingResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'section' => $this->section,
            'room' => $this->room,
            'max_students' => $this->max_students,
            'enrolled_students' => $this->enrolled_students,
            'available_spots' => $this->getAvailableSpots(),
            'is_full' => $this->isFull(),
            'class_days' => $this->class_days,
            'start_time' => $this->start_time?->format('H:i'),
            'end_time' => $this->end_time?->format('H:i'),
            'delivery_mode' => $this->delivery_mode,
            'status' => $this->status,
            'registration_open' => $this->registration_open,
            'course' => [
                'id' => $this->course->id,
                'code' => $this->course->code,
                'title' => $this->course->title,
                'credit_hours' => $this->course->credit_hours,
                'description' => $this->course->description,
            ],
            'instructor' => $this->whenLoaded('instructor', function () {
                return [
                    'id' => $this->instructor->id,
                    'name' => $this->instructor->user->full_name,
                    'email' => $this->instructor->user->email,
                ];
            }),
            'semester' => [
                'id' => $this->semester->id,
                'name' => $this->semester->name,
            ],
        ];
    }
}
