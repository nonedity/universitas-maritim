<?php

namespace Database\Factories;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => PostType::News,
            'title' => fake()->sentence(4),
            'slug' => fn (array $attributes): string => Str::slug($attributes['title']),
            'excerpt' => fake()->sentence(12),
            'body' => fake()->paragraphs(3, true),
            'image_path' => 'images/samples/news-logistics.svg',
            'published_at' => now(),
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PostType::Announcement,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}
