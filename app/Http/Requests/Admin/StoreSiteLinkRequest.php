<?php

namespace App\Http\Requests\Admin;

class StoreSiteLinkRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
