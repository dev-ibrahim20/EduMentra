<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFrontendCourseApplicationRequest extends FormRequest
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
            'gender' => ['required', 'in:male,female'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9]\d{7,14}$/'],
            'nationality' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'learning_mode' => ['required', 'in:online,in_person,hybrid'],
            'message_note' => ['nullable', 'string', 'max:5000'],
            'current_level' => ['required', 'in:beginner,intermediate,advanced'],
            'language_communication' => ['required', 'in:ar,en,both,other'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fullName' => 'الاسم',
            'gender' => 'النوع',
            'phone' => 'رقم واتساب',
            'nationality' => 'الجنسية',
            'city' => 'المدينة',
            'age' => 'العمر',
            'learning_mode' => 'نمط التعلم',
            'message_note' => 'الرسالة أو الملاحظات',
            'current_level' => 'المستوى الحالي',
            'language_communication' => 'لغة التواصل',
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
            'string' => 'يجب أن يكون :attribute نصًا.',
            'max' => 'تجاوز :attribute الحد المسموح به.',
            'min' => 'يجب أن يكون العمر سنة واحدة على الأقل.',
            'in' => 'يرجى اختيار قيمة صحيحة لحقل :attribute.',
            'regex' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
        ];
    }
}
