<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Super Administrator',
            'Website Administrator',
            'Editor',
            'Contributor',
            'Admissions Manager',
            'Auditor',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => null,
            'guard' => 'admin',
        ];
    }
}
