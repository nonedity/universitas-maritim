<?php

namespace App\Http\Requests\Admin;

class StoreFacilityRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            ...$this->imageRules(),
        ];
    }
}
