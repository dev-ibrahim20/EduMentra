<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProgramFeatureRequest extends FormRequest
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
            ...$this->translationRules(['name' => 150, 'description' => 5000]),
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'number' => [
                'required',
                'integer',
                'min:1',
                'max:999',
                Rule::unique('program_features', 'number')
                    ->where('program_id', $this->input('program_id'))
                    ->ignore($this->route('programFeature')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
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
            ...$this->translationAttributeNames(['name' => 'اسم الميزة', 'description' => 'وصف الميزة']),
            'program_id' => 'البرنامج',
            'number' => 'ترقيم الميزة',
            'name' => 'اسم الميزة',
            'description' => 'وصف الميزة',
            'picture' => 'صورة الميزة',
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
            'program_id.required' => 'اختر البرنامج التابعة له الميزة.',
            'program_id.exists' => 'البرنامج المحدد غير موجود.',
            'number.integer' => 'أدخل ترقيم الميزة كرقم صحيح.',
            'number.min' => 'يبدأ ترقيم المميزات من 1.',
            'number.unique' => 'هذا الرقم مستخدم لميزة أخرى في نفس البرنامج.',
            'picture.image' => 'الملف المرفق يجب أن يكون صورة صالحة.',
            'picture.mimes' => 'صيغة الصورة يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.extensions' => 'امتداد الصورة يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.max' => 'حجم الصورة يجب ألا يتجاوز 4 ميجابايت.',
            'picture.dimensions' => 'أبعاد الصورة يجب ألا تتجاوز 4000 × 4000 بكسل.',
        ];
    }
}
