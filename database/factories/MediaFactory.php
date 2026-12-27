<?php

namespace Database\Factories;

use App\Enums\MediaVisibility;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $id = fake()->unique()->numberBetween(1, 999999);

        return [
            'disk' => 'public',
            'path' => "uploads/contoh-media-{$id}.jpg",
            'name' => "contoh-media-{$id}.jpg",
            'mime_type' => 'image/jpeg',
            'size' => fake()->numberBetween(50_000, 900_000),
            'width' => 1200,
            'height' => 800,
            'alt_text' => 'Contoh gambar media — perlu diganti dengan foto sekolah yang sebenarnya.',
            'caption' => null,
            'credit' => null,
            'visibility' => MediaVisibility::Public,
            'collection' => 'uploads',
        ];
    }

    public function private(): static
    {
        return $this->state(fn () => ['visibility' => MediaVisibility::Private]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['visibility' => MediaVisibility::Draft]);
    }
}
