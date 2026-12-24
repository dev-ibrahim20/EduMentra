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
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*' => ['required', 'array:title,description'],
            'items.*.title' => ['required', 'string', 'max:150'],
            'items.*.description' => ['required', 'string', 'max:10000'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'items' => 'العناوين والأوصاف',
            'items.*.title' => 'العنوان',
            'items.*.description' => 'الوصف',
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
            'items.min' => 'أضف عنوانًا واحدًا على الأقل مع وصفه.',
            'items.max' => 'الحد الأقصى 20 عنوانًا.',
            'items.array' => 'العناوين والأوصاف غير صالحة.',
            'items.*.array' => 'كل عنوان يجب أن يكون معه وصف.',
            'program_id.required' => 'اختر البرنامج الخاص بالموضوع.',
            'program_id.integer' => 'البرنامج المحدد غير صالح.',
            'program_id.exists' => 'البرنامج المحدد غير موجود.',
        ];
    }
}
