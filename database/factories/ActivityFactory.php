<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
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
            'event_start_at' => fake()->dateTimeBetween('-2 months', '+1 month'),
            'event_end_at' => null,
            'location' => fake()->randomElement([null, 'Lingkungan Sekolah', 'Aula Sekolah', 'Perpustakaan']),
            'organizer' => null,
            'status' => ContentStatus::Draft,
            'seo_title' => null,
            'seo_description' => null,
            'is_featured' => false,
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

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }

    public function upcoming(): static
    {
        return $this->state(fn () => [
            'event_start_at' => now()->addDays(14),
            'event_end_at' => now()->addDays(14)->addHours(3),
        ]);
    }
}
