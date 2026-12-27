<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Site settings factory (PRD §8.7, §10.1): global key/value store for
 * school identity, SEO defaults, contact mailbox, and social profiles.
 *
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $key = fake()->unique()->word();

        return [
            'key' => $key,
            'value' => fake()->sentence(3),
            'group' => 'general',
            'updated_by' => null,
        ];
    }
}
