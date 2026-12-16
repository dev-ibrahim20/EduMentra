<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSocialMediaLinkRequest extends FormRequest
{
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
            'platform' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'between:0,65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'platform' => 'اسم المنصة',
            'url' => 'رابط الحساب',
            'is_active' => 'حالة الرابط',
            'sort_order' => 'ترتيب العرض',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'platform.required' => 'اسم المنصة مطلوب.',
            'url.required' => 'رابط الحساب مطلوب.',
            'url.url' => 'أدخل رابطًا صحيحًا يبدأ بـ http أو https.',
            'sort_order.required' => 'ترتيب العرض مطلوب.',
            'sort_order.integer' => 'ترتيب العرض يجب أن يكون رقمًا صحيحًا.',
            'sort_order.between' => 'ترتيب العرض يجب أن يكون بين 0 و65535.',
        ];
    }
}
