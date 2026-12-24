<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'slug' => fn (array $attributes): string => Str::slug($attributes['name']),
            'degree' => fake()->randomElement(['B.Sc.', 'B.Eng.']),
            'description' => fake()->paragraph(),
            'image_path' => 'images/samples/hero-vessel.svg',
        ];
    }
}
