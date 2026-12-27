<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Gallery item factory (PRD §6.9, §10.1): ordered media within an album,
 * with admin-managed captions.
 *
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_id' => Gallery::factory(),
            'media_id' => Media::factory(),
            'caption' => fake()->sentence(6),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
