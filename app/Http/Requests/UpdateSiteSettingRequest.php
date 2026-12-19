<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    use ValidatesTranslations;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $settingsExist = SiteSetting::query()
            ->where('setting_key', 'general')
            ->exists();

        return [
            ...$this->translationRules(['address' => 2000]),
            'video' => [
                Rule::requiredIf(! $settingsExist),
                'nullable',
                'file',
                'mimes:mp4,webm',
                'extensions:mp4,webm',
                'mimetypes:video/mp4,video/webm',
                'max:102400',
            ],
            'address' => ['required', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'gmail' => ['required', 'email', 'max:254'],
            'whatsapp_number' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->translationAttributeNames(['address' => 'العنوان']),
            'video' => 'الفيديو',
            'address' => 'العنوان',
            'phone' => 'رقم الهاتف',
            'gmail' => 'البريد الإلكتروني',
            'whatsapp_number' => 'رقم واتساب',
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
            'email' => 'أدخل بريدًا إلكترونيًا صحيحًا.',
            'max' => 'تجاوز :attribute الحد المسموح به.',
            'regex' => 'أدخل رقم هاتف صحيحًا مع مفتاح الدولة، مثل +201234567890.',
            'video.file' => 'يجب إرفاق ملف فيديو صالح.',
            'video.mimes' => 'صيغة الفيديو يجب أن تكون MP4 أو WEBM.',
            'video.extensions' => 'امتداد الفيديو يجب أن يكون MP4 أو WEBM.',
            'video.mimetypes' => 'محتوى الملف يجب أن يكون فيديو MP4 أو WEBM صالحًا.',
            'video.max' => 'حجم الفيديو يجب ألا يتجاوز 100 ميجابايت.',
        ];
    }
}
