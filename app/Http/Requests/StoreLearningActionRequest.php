<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLearningActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'العنوان',
            'description' => 'الوصف',
            'program_id' => 'الموضوع',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'يجب أن يكون :attribute نصًا.',
            'max' => 'تجاوز :attribute الحد المسموح به.',
            'program_id.required' => 'اختر البرنامج الخاص بالموضوع.',
            'program_id.integer' => 'البرنامج المحدد غير صالح.',
            'program_id.exists' => 'البرنامج المحدد غير موجود.',
        ];
    }
}
