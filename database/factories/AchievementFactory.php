<?php

namespace Database\Factories;

use App\Enums\AchievementLevel;
use App\Enums\ContentStatus;
use App\Models\Achievement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Structured achievement factory (PRD §6.6): achievements are structured
 * records, not free-text news.
 *
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'recipient' => null,
            'event_name' => fake()->randomElement([
                'Lomba Olimpiade Sains',
                'Kompetisi Robotika Pelajar',
                'Festival Seni Antar Pelajar',
                'Lomba Literasi Sekolah',
            ]),
            'organizer' => fake()->randomElement([
                'Dinas Pendidikan Kecamatan',
                'Kabupaten Kendal',
                'Provinsi Jawa Tengah',
                null,
            ]),
            'level' => fake()->randomElement(AchievementLevel::cases()),
            'award_rank' => fake()->randomElement([
                'Juara 1',
                'Juara 2',
                'Juara 3',
                'Finalis',
                'Peserta Teraktif',
                null,
            ]),
            'achieved_on' => null,
            'year' => fake()->numberBetween(2020, (int) date('Y')),
            'description' => fake()->sentence(12),
            'verification_status' => 'unverified',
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

    public function verified(): static
    {
        return $this->state(fn () => ['verification_status' => 'verified']);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
