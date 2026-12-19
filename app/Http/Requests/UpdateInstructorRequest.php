<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateInstructorRequest extends StoreInstructorRequest
{
    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['picture'][0] = 'nullable';
        $rules['remove_certificates'] = ['nullable', 'array'];
        $rules['remove_certificates.*'] = [
            'required',
            'integer',
            'distinct',
            Rule::exists('instructor_certificates', 'id')
                ->where('instructor_id', $this->route('instructor')?->id),
        ];

        $rules['certificate_translations'] = ['nullable', 'array'];
        $rules['certificate_translations.*'] = ['array:name_ar,name_zh'];
        $rules['certificate_translations.*.name_ar'] = ['nullable', 'string', 'max:200'];
        $rules['certificate_translations.*.name_zh'] = ['nullable', 'string', 'max:200'];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return parent::messages() + [
            'remove_certificates.*.exists' => 'الشهادة المحددة لا تتبع هذا المدرب.',
        ];
    }
}
