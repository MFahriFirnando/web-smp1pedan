<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\PageType;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

/**
 * Structural pages and sections (PRD §5.1, §8.3): the profile hub, the
 * SPMB admission hub, the privacy notice, and the homepage composition.
 *
 * PLACEHOLDER CONTENT — every body is clearly marked as unverified until
 * the school confirms the facts (PRD §2.4). Sections use typed payloads
 * rather than arbitrary HTML (PRD §10.2).
 */
class StructuralPageSeeder extends Seeder
{
    public function run(): void
    {
        $placeholder = '<p><em>Bagian ini masih berisi contoh. Data sekolah belum terverifikasi — mohon diganti dengan informasi resmi dari SMP Negeri 1 Pedan.</em></p>';

        $pages = [
            [
                'slug' => 'beranda',
                'title' => 'Beranda',
                'page_type' => PageType::Custom,
                'body' => $placeholder,
            ],
            [
                'slug' => 'profil',
                'title' => 'Profil Sekolah',
                'page_type' => PageType::Profile,
                'body' => $placeholder,
            ],
            [
                'slug' => 'sejarah',
                'title' => 'Sejarah Sekolah',
                'page_type' => PageType::Profile,
                'body' => $placeholder,
            ],
            [
                'slug' => 'visi-misi',
                'title' => 'Visi dan Misi',
                'page_type' => PageType::Profile,
                'body' => $placeholder,
            ],
            [
                'slug' => 'fasilitas',
                'title' => 'Fasilitas Sekolah',
                'page_type' => PageType::Profile,
                'body' => $placeholder,
            ],
            [
                'slug' => 'keunggulan',
                'title' => 'Keunggulan Sekolah',
                'page_type' => PageType::Profile,
                'body' => $placeholder,
            ],
            [
                'slug' => 'spmb',
                'title' => 'SPMB — Penerimaan Siswa Baru',
                'page_type' => PageType::Spmb,
                'body' => $placeholder,
            ],
            [
                'slug' => 'kebijakan-privasi',
                'title' => 'Kebijakan Privasi',
                'page_type' => PageType::Privacy,
                'body' => $placeholder,
            ],
        ];

        foreach ($pages as $pageData) {
            $page = Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'page_type' => $pageData['page_type'],
                    'status' => ContentStatus::Published,
                    'body' => $pageData['body'],
                    'published_at' => now(),
                ]
            );

            // Only the homepage and advantages pages carry seeded example
            // sections; other pages start with an empty section list.
            if (in_array($pageData['slug'], ['beranda', 'keunggulan', 'spmb'], true) && $page->sections()->count() === 0) {
                $this->seedSections($page);
            }
        }
    }

    /**
     * Example sections with typed payloads (PRD §10.2).
     */
    private function seedSections(Page $page): void
    {
        $sections = match ($page->slug) {
            'beranda' => [
                ['section_type' => 'hero', 'content' => ['heading' => 'Selamat datang di SMP Negeri 1 Pedan', 'text' => 'Teks sambutan placeholder — mohon diganti dengan message resmi sekolah.']],
                ['section_type' => 'introduction', 'content' => ['heading' => 'Tentang Sekolah', 'text' => 'Pengantar singkat placeholder — perlu diverifikasi.']],
                ['section_type' => 'advantage', 'content' => ['heading' => 'Mengapa SMP Negeri 1 Pedan?', 'text' => 'Daftar keunggulan placeholder — perlu diverifikasi.']],
            ],
            'keunggulan' => [
                ['section_type' => 'advantage', 'content' => ['heading' => 'Keunggulan 1 (contoh)', 'text' => 'Isi keunggulan placeholder — mohon diganti dengan data resmi.']],
                ['section_type' => 'advantage', 'content' => ['heading' => 'Keunggulan 2 (contoh)', 'text' => 'Isi keunggulan placeholder — mohon diganti dengan data resmi.']],
            ],
            'spmb' => [
                ['section_type' => 'spmb_cta', 'content' => ['heading' => 'Pendaftaran Siswa Baru', 'text' => 'Informasi SPMB placeholder — jadwal dan requirements perlu diverifikasi sekolah.']],
                ['section_type' => 'timeline', 'content' => ['heading' => 'Linimasa SPMB (contoh)', 'text' => 'Linimasa placeholder — mohon diganti dengan jadwal resmi.']],
            ],
            default => [],
        };

        foreach ($sections as $index => $section) {
            PageSection::create([
                'page_id' => $page->getKey(),
                'section_type' => $section['section_type'],
                'content_json' => $section['content'],
                'display_order' => $index,
                'enabled' => true,
            ]);
        }
    }
}
