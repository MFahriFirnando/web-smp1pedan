<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Placeholder taxonomy (PRD §7.1, §8.3): categories and tags are managed
 * by admins, not hard-coded. These seed values are editable examples —
 * replace them with the school's real categories before launch.
 */
class CategorySeeder extends Seeder
{
    /**
     * @var array<string, array<int, string>> content type => category names
     */
    private const CATEGORIES = [
        'activity' => ['Kegiatan Sekolah', 'Akademik', 'Seni & Budaya', 'Keagamaan', 'Olahraga', 'Lingkungan', 'Kesiswaan'],
        'post' => ['Berita Sekolah', 'Penghargaan', 'Kerja Sama', 'Informasi Umum'],
        'achievement' => ['Olimpiade', 'Lomba', 'Proyek', 'Prestasi Lainnya'],
        'program' => ['Akademik', 'Non-Akademik', 'Penguatan Karakter', 'Ekstrakurikuler'],
        'gallery' => ['Dokumentasi Kegiatan', 'Fasilitas Sekolah', 'Upacara', 'Kegiatan Lapangan'],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $contentType => $names) {
            foreach ($names as $name) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($name), 'content_type' => $contentType],
                    ['name' => $name],
                );
            }
        }

        // Tags share the categories table with content_type "tag"
        // (PRD §10.1 taggables pivot).
        foreach (['Umum', 'Penting', 'Baru'] as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name), 'content_type' => 'tag'],
                ['name' => $name],
            );
        }
    }
}
