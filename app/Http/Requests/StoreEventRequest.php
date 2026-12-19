<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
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
            ...$this->translationRules(['name' => 150, 'title' => 200, 'description' => 10000, 'second_description' => 20000, 'location' => 255]),
            'name' => ['required', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:10000'],
            'second_description' => ['required', 'string', 'max:20000'],
            'date' => ['required', 'date_format:Y-m-d'],
            'event_time' => ['required', 'date_format:H:i'],
            'time' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999.99'],
            'duration_unit' => ['required', 'in:hours,days'],
            'location' => ['required', 'string', 'max:255'],
            'picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'event_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->translationAttributeNames(['name' => 'اسم الفعالية', 'title' => 'عنوان الفعالية', 'description' => 'الوصف المختصر', 'second_description' => 'الوصف التفصيلي', 'location' => 'مكان الفعالية']),
            'name' => 'اسم الفعالية',
            'title' => 'عنوان الفعالية',
            'description' => 'الوصف المختصر',
            'second_description' => 'الوصف التفصيلي',
            'date' => 'تاريخ الفعالية',
            'event_time' => 'موعد بدء الفعالية',
            'time' => 'مدة الفعالية',
            'duration_unit' => 'وحدة مدة الفعالية',
            'location' => 'مكان الفعالية',
            'picture' => 'صورة الفعالية',
            'event_price' => 'سعر الفعالية',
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
            'date_format' => 'صيغة :attribute غير صحيحة.',
            'numeric' => 'يجب أن تكون قيمة :attribute رقمًا.',
            'decimal' => 'يجب ألا تحتوي قيمة :attribute على أكثر من منزلتين عشريتين.',
            'min' => 'قيمة :attribute أقل من الحد المسموح به.',
            'in' => 'يرجى اختيار قيمة صحيحة لحقل :attribute.',
        ];
    }
}
