<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use App\Models\Offer;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOfferRequest extends FormRequest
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
            ...$this->translationRules(['name' => 150]),
            'name' => ['required', 'string', 'max:150'],
            'count_student' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'price_type' => ['required', 'string', Rule::in(Offer::PRICE_TYPES)],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'price_after_discount' => ['required', 'numeric', 'min:0', 'lte:price', 'max:99999999.99'],
            'courses' => ['required', 'array', 'min:1'],
            'courses.*' => ['required', 'integer', 'distinct', 'exists:programs_details,id,duration_unit,hours'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->translationAttributeNames(['name' => 'اسم العرض']),
            'name' => 'اسم العرض',
            'count_student' => 'عدد الطلاب',
            'price_type' => 'نوع السعر',
            'price' => 'السعر قبل الخصم',
            'price_after_discount' => 'السعر بعد الخصم',
            'courses' => 'الكورسات',
            'courses.*' => 'الكورس',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'courses.required' => 'اختر كورسًا واحدًا على الأقل.',
            'courses.min' => 'اختر كورسًا واحدًا على الأقل.',
            'courses.*.distinct' => 'لا يمكن اختيار الكورس نفسه أكثر من مرة.',
            'courses.*.exists' => 'يمكن ربط العرض بالكورسات المسجلة بوحدة الساعات فقط.',
            'price.gt' => 'السعر قبل الخصم يجب أن يكون أكبر من صفر.',
            'price_after_discount.lte' => 'السعر بعد الخصم يجب ألا يتجاوز السعر قبل الخصم.',
        ];
    }
}
