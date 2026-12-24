<?php

namespace App\Http\Requests\Admin;

class StoreMaritimeCourseRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'requirements' => ['nullable', 'string'],
            'certificate' => ['nullable', 'string', 'max:255'],
            ...$this->imageRules(),
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
