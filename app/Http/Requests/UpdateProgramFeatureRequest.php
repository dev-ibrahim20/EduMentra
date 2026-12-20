<?php

namespace App\Http\Requests;

class UpdateProgramFeatureRequest extends StoreProgramFeatureRequest
{
    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['picture'][0] = 'nullable';

        return $rules;
    }
}
