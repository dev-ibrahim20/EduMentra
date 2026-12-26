<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProgramDetailRequest extends FormRequest
{
    use ValidatesTranslations;

    protected function prepareForValidation(): void
    {
        $this->trimTranslatedLists(['features']);
    }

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
            ...$this->translationRules(['course_name' => 150, 'course_instructor' => 150, 'second_description' => 20000], ['features' => 255]),
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'course_name' => ['nullable', 'string', 'max:150'],
            'picture' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'programming_duration' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'duration_unit' => ['required', 'in:hours,days,months'],
            'number_of_levels' => ['required', 'integer', 'min:1', 'max:65535'],
            'course_instructor' => ['required', 'string', 'max:150'],
            'course_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'second_description' => ['required', 'string', 'max:20000'],
            'features' => ['required', 'array', 'min:1', 'max:30'],
            'features.*' => ['required', 'string', 'max:255', 'distinct'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->translationAttributeNames(['course_name' => 'اسم الكورس', 'course_instructor' => 'اسم المدرب', 'second_description' => 'الوصف التفصيلي', 'features' => 'مميزات الكورس']),
            'program_id' => 'البرنامج',
            'course_name' => 'اسم الكورس',
            'picture' => 'صورة الكورس',
            'programming_duration' => 'مدة الكورس',
            'duration_unit' => 'وحدة المدة',
            'number_of_levels' => 'عدد المستويات',
            'course_instructor' => 'اسم المدرب',
            'course_price' => 'سعر الكورس',
            'second_description' => 'الوصف التفصيلي',
            'features' => 'مميزات الكورس',
            'features.*' => 'الميزة',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'program_id.required' => 'اختر البرنامج التابع له الكورس.',
            'program_id.exists' => 'البرنامج المحدد غير موجود.',
            'picture.image' => 'صورة الكورس يجب أن تكون صورة صالحة.',
            'picture.mimes' => 'صيغة صورة الكورس يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.extensions' => 'امتداد صورة الكورس يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.max' => 'حجم صورة الكورس يجب ألا يتجاوز 4 ميجابايت.',
            'picture.dimensions' => 'أبعاد صورة الكورس يجب ألا تتجاوز 4000 × 4000 بكسل.',
            'picture.uploaded' => 'تعذر رفع صورة الكورس. تأكد أن حجمها لا يتجاوز 4 ميجابايت.',
            'duration_unit.in' => 'اختر وحدة مدة صحيحة: ساعات أو أيام أو شهور.',
            'features.required' => 'أضف ميزة واحدة على الأقل.',
            'features.min' => 'أضف ميزة واحدة على الأقل.',
            'features.max' => 'الحد الأقصى للمميزات هو 30 ميزة.',
            'features.*.required' => 'اكتب نص الميزة أو احذف الحقل الفارغ.',
            'features.*.distinct' => 'لا يمكن تكرار الميزة نفسها.',
        ];
    }
}
