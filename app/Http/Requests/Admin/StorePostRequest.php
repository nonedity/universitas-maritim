<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostType;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class StorePostRequest extends AdminRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, [UserRole::Admin, UserRole::Editor], true);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(PostType::class)],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            ...$this->imageRules(),
            'published_at' => ['nullable', 'date'],
        ];
    }
}
