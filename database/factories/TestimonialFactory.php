<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'quote' => fake()->sentence(16),
            'photo_path' => 'images/samples/avatar-dimas.svg',
            'is_active' => true,
        ];
    }
}
