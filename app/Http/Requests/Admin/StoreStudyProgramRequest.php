<?php

namespace App\Http\Requests\Admin;

class StoreStudyProgramRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            ...$this->imageRules(),
        ];
    }
}
