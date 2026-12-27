<?php

namespace Database\Factories;

use App\Models\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageSection>
 */
class PageSectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'section_type' => fake()->randomElement(['hero', 'introduction', 'advantage', 'spmb_cta', 'partners']),
            'content_json' => [
                'heading' => fake()->sentence(4),
                'text' => fake()->sentence(12),
            ],
            'display_order' => fake()->numberBetween(0, 10),
            'enabled' => true,
        ];
    }

    public function disabled(): static
    {
        return $this->state(fn () => ['enabled' => false]);
    }
}
