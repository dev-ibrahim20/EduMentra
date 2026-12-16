<?php

namespace App\Http\Requests;

class UpdateLearningActionRequest extends StoreLearningActionRequest
{
    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['picture'][0] = 'sometimes';

        return $rules;
    }
}
