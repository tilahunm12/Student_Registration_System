<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('instructor');
    }

    public function rules(): array
    {
        return [
            'assignment' => ['sometimes', 'numeric', 'between:0,100'],
            'quiz' => ['sometimes', 'numeric', 'between:0,100'],
            'mid_exam' => ['sometimes', 'numeric', 'between:0,100'],
            'final_exam' => ['sometimes', 'numeric', 'between:0,100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ];
    }
}
