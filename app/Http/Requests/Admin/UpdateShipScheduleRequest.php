<?php

namespace App\Http\Requests\Admin;

use App\Enums\ShipScheduleStatus;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }

    public function rules(): array
    {
        return [
            'maritime_course_id' => ['nullable', 'exists:maritime_courses,id'],
            'ship_name' => ['required', 'string', 'max:255'],
            'departure_port' => ['required', 'string', 'max:255'],
            'route' => ['required', 'string', 'max:255'],
            'departs_at' => ['required', 'date'],
            'returns_at' => ['required', 'date', 'after_or_equal:departs_at'],
            'quota' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(ShipScheduleStatus::class)],
        ];
    }
}
