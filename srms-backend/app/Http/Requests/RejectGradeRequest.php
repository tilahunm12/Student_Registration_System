<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role->name, ['registrar', 'admin']);
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:500'],
        ];
    }
}
