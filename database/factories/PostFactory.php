<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(14),
            'body' => '<p>'.fake()->paragraphs(3, true).'</p>',
            'status' => ContentStatus::Draft,
            'seo_title' => null,
            'seo_description' => null,
            'published_at' => null,
            'scheduled_for' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ]);
    }
}
