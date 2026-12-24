<?php

namespace Database\Factories;

use App\Enums\ShipScheduleStatus;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShipSchedule>
 */
class ShipScheduleFactory extends Factory
{
    public function definition(): array
    {
        $departsAt = now()->addDays(7);

        return [
            'maritime_course_id' => MaritimeCourse::factory(),
            'ship_name' => 'KM '.fake()->lastName(),
            'departure_port' => fake()->city(),
            'route' => fake()->city().' - '.fake()->city(),
            'departs_at' => $departsAt,
            'returns_at' => $departsAt->copy()->addDays(7),
            'quota' => fake()->numberBetween(20, 120),
            'status' => ShipScheduleStatus::Scheduled,
        ];
    }

    public function withoutCourse(): static
    {
        return $this->state(fn (array $attributes) => [
            'maritime_course_id' => null,
        ]);
    }
}
