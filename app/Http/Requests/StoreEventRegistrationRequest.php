<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRegistrationRequest extends FormRequest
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
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'name' => ['required', 'string', 'max:150'],
            'whatsapp_number' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'count' => ['required', 'integer', 'min:1', 'max:1000000'],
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
            'event_id' => 'الفعالية',
            'name' => 'اسم المسجل',
            'whatsapp_number' => 'رقم واتساب',
            'count' => 'عدد الحضور',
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
            'min' => 'يجب أن يكون عدد الحضور شخصًا واحدًا على الأقل.',
            'regex' => 'أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.',
        ];
    }
}
