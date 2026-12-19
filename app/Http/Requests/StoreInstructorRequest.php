<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInstructorRequest extends FormRequest
{
    use ValidatesTranslations;

    protected function prepareForValidation(): void
    {
        $this->splitTranslatedLists(['language', 'teaching_focus']);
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
            ...$this->translationRules(['name' => 150, 'description' => 10000, 'specialization' => 150, 'title_job' => 150], ['language' => 80, 'teaching_focus' => 150]),
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'specialization' => ['required', 'string', 'max:150'],
            'picture' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'title_job' => ['required', 'string', 'max:150'],
            'language' => ['required', 'array', 'min:1', 'max:20'],
            'language.*' => ['required', 'string', 'max:80', 'distinct'],
            'teacher_format' => ['required', 'in:online,in_person,hybrid'],
            'teaching_focus' => ['required', 'array', 'min:1', 'max:20'],
            'teaching_focus.*' => ['required', 'string', 'max:150', 'distinct'],
            'experience' => ['required', 'integer', 'min:0', 'max:80'],
            'certificates' => ['nullable', 'array'],
            'certificates.*' => ['required', 'array:name,name_ar,name_zh,picture'],
            'certificates.*.name' => ['required', 'string', 'max:200'],
            'certificates.*.name_ar' => ['nullable', 'string', 'max:200'],
            'certificates.*.name_zh' => ['nullable', 'string', 'max:200'],
            'certificates.*.picture' => [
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
            ...$this->translationAttributeNames(['name' => 'اسم المدرب', 'description' => 'الوصف', 'specialization' => 'التخصص', 'title_job' => 'المسمى الوظيفي', 'language' => 'اللغات', 'teaching_focus' => 'مجالات التركيز']),
            'name' => 'اسم المدرب',
            'description' => 'الوصف',
            'specialization' => 'التخصص',
            'picture' => 'الصورة الشخصية',
            'title_job' => 'المسمى الوظيفي',
            'language' => 'اللغات',
            'language.*' => 'اللغة',
            'teacher_format' => 'نمط التدريس',
            'teaching_focus' => 'مجالات التركيز',
            'teaching_focus.*' => 'مجال التركيز',
            'experience' => 'سنوات الخبرة',
            'certificates.*.name' => 'اسم الشهادة',
            'certificates.*.name_ar' => 'اسم الشهادة (بالعربية)',
            'certificates.*.name_zh' => 'اسم الشهادة (بالصينية)',
            'certificates.*.picture' => 'صورة الشهادة',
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
            'array' => 'أدخل :attribute بطريقة صحيحة.',
            'min' => 'أضف قيمة واحدة على الأقل في :attribute.',
            'max' => 'تجاوز :attribute الحد المسموح به.',
            'distinct' => 'لا يمكن تكرار :attribute.',
            'teacher_format.in' => 'اختر نمط تدريس صحيحًا.',
            'experience.integer' => 'أدخل سنوات الخبرة كرقم صحيح.',
            'experience.min' => 'لا يمكن أن تكون سنوات الخبرة أقل من صفر.',
            'experience.max' => 'الحد الأقصى لسنوات الخبرة هو 80 سنة.',
            'picture.image' => 'الصورة الشخصية يجب أن تكون صورة صالحة.',
            'picture.mimes' => 'صيغة الصورة الشخصية يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.extensions' => 'امتداد الصورة الشخصية يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.max' => 'حجم الصورة الشخصية يجب ألا يتجاوز 4 ميجابايت.',
            'picture.dimensions' => 'أبعاد الصورة الشخصية يجب ألا تتجاوز 4000 × 4000 بكسل.',
            'certificates.max' => 'يمكن إضافة 20 شهادة كحد أقصى.',
            'certificates.*.array' => 'أدخل اسم الشهادة وصورتها معًا.',
            'certificates.*.name.required' => 'اسم كل شهادة مضافة مطلوب.',
            'certificates.*.picture.required' => 'ارفع صورة لكل شهادة مضافة.',
            'certificates.*.picture.image' => 'ملف الشهادة يجب أن يكون صورة صالحة.',
            'certificates.*.picture.mimes' => 'صيغة صورة الشهادة يجب أن تكون JPG أو PNG أو WEBP.',
            'certificates.*.picture.extensions' => 'امتداد صورة الشهادة يجب أن يكون JPG أو PNG أو WEBP.',
            'certificates.*.picture.max' => 'حجم صورة الشهادة يجب ألا يتجاوز 4 ميجابايت.',
            'certificates.*.picture.dimensions' => 'أبعاد صورة الشهادة يجب ألا تتجاوز 4000 × 4000 بكسل.',
        ];
    }
}
