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
            'topic' => ['required', 'string', 'max:150'],
            'picture' => ['required', 'array', 'size:2'],
            'picture.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4000,max_height=4000',
            ],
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
            'topic' => 'الموضوع',
            'picture' => 'الصور',
            'picture.*' => 'الصورة',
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
            'picture.array' => 'يجب اختيار صورتين.',
            'picture.size' => 'يجب اختيار صورتين بالضبط.',
            'picture.*.image' => 'كل ملف مرفق يجب أن يكون صورة صالحة.',
            'picture.*.mimes' => 'صيغة الصور يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.*.extensions' => 'امتداد الصور يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.*.max' => 'يجب ألا يتجاوز حجم كل صورة 4 ميجابايت.',
            'picture.*.dimensions' => 'يجب ألا تتجاوز أبعاد كل صورة 4000 × 4000 بكسل.',
        ];
    }
}
