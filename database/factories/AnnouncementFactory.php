<?php

namespace Database\Factories;

use App\Enums\AnnouncementPriority;
use App\Enums\ContentStatus;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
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
            'body' => '<p>'.fake()->paragraphs(2, true).'</p>',
            'priority' => AnnouncementPriority::Normal,
            'audience' => null,
            'effective_at' => null,
            'expires_at' => null,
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

    public function expired(): static
    {
        return $this->published()->state(fn () => [
            'effective_at' => now()->subDays(30),
            'expires_at' => now()->subDay(),
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn () => ['priority' => AnnouncementPriority::Urgent]);
    }
}
