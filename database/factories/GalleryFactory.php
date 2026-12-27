<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Gallery album factory (PRD §6.9): albums with ordered media items,
 * captions, and an editable cover.
 *
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'event_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->sentence(12),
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
