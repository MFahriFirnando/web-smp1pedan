<?php

namespace Database\Factories;

use App\Enums\PageType;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'page_type' => PageType::Custom,
            'status' => 'draft',
            'body' => '<p>Contoh isi halaman — perlu diverifikasi oleh pihak sekolah.</p>',
            'seo_title' => null,
            'seo_description' => null,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function profile(): static
    {
        return $this->state(fn () => ['page_type' => PageType::Profile]);
    }

    public function spmb(): static
    {
        return $this->state(fn () => ['page_type' => PageType::Spmb]);
    }

    public function privacy(): static
    {
        return $this->state(fn () => ['page_type' => PageType::Privacy]);
    }
}
