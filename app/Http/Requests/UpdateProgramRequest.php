<?php

namespace App\Http\Requests;

class UpdateProgramRequest extends StoreProgramRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['picture.0'][0] = 'nullable';

        return $rules;
    }
}
