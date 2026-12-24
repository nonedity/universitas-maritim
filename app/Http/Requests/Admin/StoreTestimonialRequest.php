<?php

namespace App\Http\Requests\Admin;

class StoreTestimonialRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string'],
            ...$this->imageRules('photo'),
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
