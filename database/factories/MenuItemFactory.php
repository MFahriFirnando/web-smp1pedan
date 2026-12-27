<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Public navigation factory (PRD §5.3, §8.7): admins edit labels, order,
 * visibility, and internal/external destinations.
 *
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $label = fake()->unique()->word();

        return [
            'label' => Str::title($label),
            'url' => '/'.$label,
            'parent_id' => null,
            'position' => fake()->numberBetween(0, 10),
            'is_visible' => true,
            'target' => '_self',
        ];
    }

    /** Top-level navigation item. */
    public function topLevel(): static
    {
        return $this->state(fn () => ['parent_id' => null]);
    }

    /** External link opening in a new tab. */
    public function external(): static
    {
        return $this->state(fn () => [
            'url' => 'https://example.com',
            'target' => '_blank',
        ]);
    }
}
