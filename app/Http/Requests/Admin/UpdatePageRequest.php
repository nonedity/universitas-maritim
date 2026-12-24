<?php

namespace App\Http\Requests\Admin;

class UpdatePageRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            ...$this->imageRules(),
        ];
    }
}
