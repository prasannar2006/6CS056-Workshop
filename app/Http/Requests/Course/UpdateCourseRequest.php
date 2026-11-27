<?php

namespace App\Http\Requests\Course;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'duration' => ['sometimes', 'required', 'integer', 'min:1', 'max:520'],
            'fee' => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => ['sometimes', 'required', 'in:Easy,Medium,Hard'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ];
    }
}
