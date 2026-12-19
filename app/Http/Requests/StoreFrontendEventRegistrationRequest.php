<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFrontendEventRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9]\d{7,14}$/'],
            'participants' => ['required', 'integer', 'min:1', 'max:20'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fullName' => 'الاسم بالكامل',
            'phone' => 'رقم الواتساب',
            'participants' => 'عدد المشاركين',
            'nationality' => 'الجنسية',
            'notes' => 'الملاحظات',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'integer' => 'يجب أن تكون قيمة :attribute رقمًا صحيحًا.',
            'exists' => 'الفعالية المحددة غير موجودة.',
            'string' => 'يجب أن يكون :attribute نصًا.',
            'max' => 'تجاوز :attribute الحد المسموح به.',
            'min' => 'يجب أن يكون عدد المشاركين شخصًا واحدًا على الأقل.',
            'regex' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
        ];
    }
}
