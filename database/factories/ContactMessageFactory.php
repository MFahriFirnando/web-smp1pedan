<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Contact form submission factory (PRD §6.11): only the minimum personal
 * data needed is collected; submissions are never exposed publicly.
 *
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'subject' => fake()->randomElement([
                'PertanyaanProgram',
                null,
            ]),
            'message' => fake()->paragraphs(2, true),
            'status' => 'new',
        ];
    }

    public function read(): static
    {
        return $this->state(fn () => ['status' => 'read']);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['status' => 'archived']);
    }
}
