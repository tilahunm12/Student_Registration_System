<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_offering_id.required' => 'Course is required.',
            'course_offering_id.exists' => 'The selected course offering does not exist.',
        ];
    }
}
