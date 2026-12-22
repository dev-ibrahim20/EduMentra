<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBlogRequest extends FormRequest
{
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
            'name_en' => ['required', 'string', 'max:150'],
            'name_ar' => ['required', 'string', 'max:150'],
            'name_zh' => ['required', 'string', 'max:150'],
            'short_description_en' => ['required', 'string', 'max:255'],
            'short_description_ar' => ['required', 'string', 'max:255'],
            'short_description_zh' => ['required', 'string', 'max:255'],
            'reading_time' => ['required', 'integer', 'min:1', 'max:65535'],
            'picture' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'extensions:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:max_width=4000,max_height=4000',
            ],
            'detailed_description_en' => ['required', 'string', 'max:50000'],
            'detailed_description_ar' => ['required', 'string', 'max:50000'],
            'detailed_description_zh' => ['required', 'string', 'max:50000'],
            'tag_one_en' => ['nullable', 'required_with:tag_one_ar,tag_one_zh', 'string', 'max:80'],
            'tag_one_ar' => ['nullable', 'required_with:tag_one_en,tag_one_zh', 'string', 'max:80'],
            'tag_one_zh' => ['nullable', 'required_with:tag_one_en,tag_one_ar', 'string', 'max:80'],
            'tag_two_en' => ['nullable', 'required_with:tag_two_ar,tag_two_zh', 'string', 'max:80'],
            'tag_two_ar' => ['nullable', 'required_with:tag_two_en,tag_two_zh', 'string', 'max:80'],
            'tag_two_zh' => ['nullable', 'required_with:tag_two_en,tag_two_ar', 'string', 'max:80'],
            'title' => ['required', 'array', 'min:1', 'max:20'],
            'title.*' => ['required', 'array:question_en,question_ar,question_zh,answer_en,answer_ar,answer_zh'],
            'title.*.question_en' => ['required', 'string', 'max:255'],
            'title.*.question_ar' => ['required', 'string', 'max:255'],
            'title.*.question_zh' => ['required', 'string', 'max:255'],
            'title.*.answer_en' => ['required', 'string', 'max:10000'],
            'title.*.answer_ar' => ['required', 'string', 'max:10000'],
            'title.*.answer_zh' => ['required', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name_en' => 'اسم المدونة بالإنجليزية',
            'name_ar' => 'اسم المدونة بالعربية',
            'name_zh' => 'اسم المدونة بالصينية',
            'short_description_en' => 'الوصف المختصر بالإنجليزية',
            'short_description_ar' => 'الوصف المختصر بالعربية',
            'short_description_zh' => 'الوصف المختصر بالصينية',
            'reading_time' => 'مدة القراءة بالدقائق',
            'picture' => 'الصورة',
            'detailed_description_en' => 'الوصف التفصيلي بالإنجليزية',
            'detailed_description_ar' => 'الوصف التفصيلي بالعربية',
            'detailed_description_zh' => 'الوصف التفصيلي بالصينية',
            'tag_one_en' => 'التصنيف الأول بالإنجليزية',
            'tag_one_ar' => 'التصنيف الأول بالعربية',
            'tag_one_zh' => 'التصنيف الأول بالصينية',
            'tag_two_en' => 'التصنيف الثاني بالإنجليزية',
            'tag_two_ar' => 'التصنيف الثاني بالعربية',
            'tag_two_zh' => 'التصنيف الثاني بالصينية',
            'title' => 'الأسئلة',
            'title.*.question_en' => 'السؤال بالإنجليزية',
            'title.*.question_ar' => 'السؤال بالعربية',
            'title.*.question_zh' => 'السؤال بالصينية',
            'title.*.answer_en' => 'الإجابة بالإنجليزية',
            'title.*.answer_ar' => 'الإجابة بالعربية',
            'title.*.answer_zh' => 'الإجابة بالصينية',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'required_with' => 'حقل :attribute مطلوب عند إدخال التصنيف بلغة أخرى.',
            'reading_time.integer' => 'مدة القراءة يجب أن تكون رقمًا صحيحًا بالدقائق.',
            'reading_time.min' => 'مدة القراءة يجب أن تكون دقيقة واحدة على الأقل.',
            'reading_time.max' => 'مدة القراءة يجب ألا تتجاوز 65535 دقيقة.',
            'title.min' => 'أضف سؤالًا واحدًا على الأقل.',
            'title.max' => 'يمكن إضافة 20 سؤالًا كحد أقصى.',
            'picture.image' => 'الملف المرفق يجب أن يكون صورة صالحة.',
            'picture.mimes' => 'صيغة الصورة يجب أن تكون JPG أو PNG أو WEBP.',
            'picture.extensions' => 'امتداد الصورة يجب أن يكون JPG أو PNG أو WEBP.',
            'picture.max' => 'حجم الصورة يجب ألا يتجاوز 4 ميجابايت.',
            'picture.dimensions' => 'أبعاد الصورة يجب ألا تتجاوز 4000 × 4000 بكسل.',
            'title.*.question_en.required' => 'حقل السؤال بالإنجليزية مطلوب.',
            'title.*.question_ar.required' => 'حقل السؤال بالعربية مطلوب.',
            'title.*.question_zh.required' => 'حقل السؤال بالصينية مطلوب.',
            'title.*.answer_en.required' => 'حقل الإجابة بالإنجليزية مطلوب.',
            'title.*.answer_ar.required' => 'حقل الإجابة بالعربية مطلوب.',
            'title.*.answer_zh.required' => 'حقل الإجابة بالصينية مطلوب.',
        ];
    }
}
