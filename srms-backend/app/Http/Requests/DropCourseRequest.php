<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DropCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'registration_id' => ['required', 'exists:registrations,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'registration_id.required' => 'Registration ID is required.',
            'registration_id.exists' => 'The selected registration does not exist.',
        ];
    }
}
