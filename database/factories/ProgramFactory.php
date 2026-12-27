<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Enums\ProgramPhase;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * School program factory (PRD §6.5): editorial workflow status is
 * separate from the delivery phase.
 *
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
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
            'summary' => fake()->sentence(12),
            'description' => '<p>'.fake()->paragraphs(2, true).'</p>',
            'objective' => fake()->sentence(10),
            'audience' => fake()->randomElement(['Seluruh peserta didik', 'Peserta didik kelas 7', 'OSIS dan Pramuka', null]),
            'schedule' => fake()->randomElement(['Setiap hari Selasa', 'Tiap bulan', 'Semester ganjil', null]),
            'outcomes' => fake()->sentence(10),
            'phase' => fake()->randomElement(ProgramPhase::cases()),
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

    public function active(): static
    {
        return $this->state(fn () => ['phase' => ProgramPhase::Active]);
    }
}
