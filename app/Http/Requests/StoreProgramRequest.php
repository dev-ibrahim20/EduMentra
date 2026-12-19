<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProgramRequest extends FormRequest
{
    use ValidatesTranslations;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules(['name' => 150, 'description' => 10000, 'tag' => 80]),
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'tag' => ['required', 'string', 'max:80'],
            'picture' => [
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
            ...$this->translationAttributeNames(['name' => 'اسم البرنامج', 'description' => 'وصف البرنامج', 'tag' => 'التصنيف']),
            'name' => 'اسم البرنامج',
            'description' => 'وصف البرنامج',
            'tag' => 'التصنيف',
            'picture' => 'صورة البرنامج',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'picture.image' => 'الملف المرفق يجب أن يكون صورة صالحة.',
            'picture.mimes' => 'صيغة الصورة يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.extensions' => 'امتداد الصورة يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.max' => 'حجم الصورة يجب ألا يتجاوز 4 ميجابايت.',
            'picture.dimensions' => 'أبعاد الصورة يجب ألا تتجاوز 4000 × 4000 بكسل.',
        ];
    }
}
