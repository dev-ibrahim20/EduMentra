<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerReviewRequest extends FormRequest
{
    use ValidatesTranslations;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules(['name' => 150, 'comment' => 5000, 'system_type' => 100]),
            'name' => ['required', 'string', 'max:150'],
            'comment' => ['required', 'string', 'max:5000'],
            'system_type' => ['required', 'string', 'max:100'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=3000,max_height=3000',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->translationAttributeNames(['name' => 'الاسم', 'comment' => 'التعليق', 'system_type' => 'نوع النظام']),
            'name' => 'الاسم',
            'comment' => 'التعليق',
            'system_type' => 'نوع النظام',
            'image' => 'الصورة',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'comment.required' => 'التعليق مطلوب.',
            'system_type.required' => 'نوع النظام مطلوب.',
            'image.image' => 'الملف المرفق يجب أن يكون صورة صالحة.',
            'image.mimes' => 'صيغة الصورة يجب أن تكون JPG أو PNG أو WEBP.',
            'image.extensions' => 'امتداد الصورة يجب أن يكون JPG أو PNG أو WEBP.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
            'image.dimensions' => 'أبعاد الصورة يجب ألا تتجاوز 3000 × 3000 بكسل.',
        ];
    }
}
