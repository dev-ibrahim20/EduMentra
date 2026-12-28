<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidatesTranslations;
use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    use ValidatesTranslations;

    /**
     * MP4 files are also detected as QuickTime, M4V or audio/mp4 depending on the device or program that made them.
     *
     * @var list<string>
     */
    private const VIDEO_MIME_TYPES = [
        'video/mp4',
        'video/quicktime',
        'video/x-m4v',
        'audio/mp4',
        'video/webm',
    ];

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
                'extensions:mp4,webm',
                'mimetypes:'.implode(',', self::VIDEO_MIME_TYPES),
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
            'video.uploaded' => 'تعذر رفع الفيديو إلى الخادم. الحد الذي يسمح به الخادم حاليًا هو '.ini_get('upload_max_filesize').'، فتأكد أن حجم الفيديو أقل منه ثم أعد المحاولة.',
            'video.extensions' => 'امتداد الفيديو يجب أن يكون MP4 أو WEBM.',
            'video.mimetypes' => 'محتوى الملف يجب أن يكون فيديو MP4 أو WEBM صالحًا.',
            'video.max' => 'حجم الفيديو يجب ألا يتجاوز 100 ميجابايت.',
        ];
    }
}
