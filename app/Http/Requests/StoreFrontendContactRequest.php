<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFrontendContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'max:254'],
            'phone' => ['required', 'string', 'max:30'],
            'course_id' => ['required', 'integer', 'exists:programs_details,id'],
            'learning_mode' => ['required', 'in:online,offline,hybrid'],
            'nationality' => ['required', 'string', 'min:2', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:10000'],
        ];
    }
}
