<?php

namespace Database\Factories;

use App\Models\Revision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Content revision factory (PRD §9.3, §10.1): who changed what and when.
 *
 * @extends Factory<Revision>
 */
class RevisionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content_type' => 'Post',
            'content_id' => fake()->numberBetween(1, 100),
            'version' => 1,
            'payload' => [
                'title' => fake()->sentence(4),
                'summary' => fake()->sentence(10),
            ],
            'changed_by' => null,
        ];
    }
}
