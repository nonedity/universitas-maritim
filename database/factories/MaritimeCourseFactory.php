<?php

namespace Database\Factories;

use App\Models\MaritimeCourse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MaritimeCourse>
 */
class MaritimeCourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'slug' => fn (array $attributes): string => Str::slug($attributes['name']),
            'category' => fake()->randomElement(['Safety & Survival', 'Navigation', 'Engineering']),
            'description' => fake()->paragraph(),
            'duration_days' => fake()->numberBetween(1, 30),
            'requirements' => fake()->sentence(10),
            'certificate' => 'STCW',
            'image_path' => 'images/samples/hero-survival.svg',
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
