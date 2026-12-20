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
        $pictureRules = [
            'image',
            'mimes:jpg,jpeg,png,webp',
            'extensions:jpg,jpeg,png,webp',
            'max:4096',
            'dimensions:max_width=4000,max_height=4000',
        ];

        return [
            ...$this->translationRules(['name' => 150, 'description' => 10000, 'tag' => 80]),
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'tag' => ['required', 'string', 'max:80'],
            'picture' => ['nullable', 'array:0,1'],
            'picture.0' => ['required', ...$pictureRules],
            'picture.1' => ['nullable', ...$pictureRules],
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
            'picture' => 'صور البرنامج',
            'picture.0' => 'الصورة الأساسية',
            'picture.1' => 'الصورة الثانية',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'picture.array' => 'يمكن إضافة صورتين فقط للبرنامج.',
            'picture.0.required' => 'الصورة الأساسية للبرنامج مطلوبة.',
            'picture.*.image' => ':attribute يجب أن تكون صورة صالحة.',
            'picture.*.mimes' => 'صيغة :attribute يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.*.extensions' => 'امتداد :attribute يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.*.max' => 'حجم :attribute يجب ألا يتجاوز 4 ميجابايت.',
            'picture.*.dimensions' => 'أبعاد :attribute يجب ألا تتجاوز 4000 × 4000 بكسل.',
        ];
    }
}
