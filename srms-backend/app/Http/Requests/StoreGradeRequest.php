<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('instructor');
    }

    public function rules(): array
    {
        return [
            'registration_id' => ['required', 'integer', 'exists:registrations,id'],
            'assignment' => ['required', 'numeric', 'between:0,100'],
            'quiz' => ['required', 'numeric', 'between:0,100'],
            'mid_exam' => ['required', 'numeric', 'between:0,100'],
            'final_exam' => ['required', 'numeric', 'between:0,100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ];
    }
}
