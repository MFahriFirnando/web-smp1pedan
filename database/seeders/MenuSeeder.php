<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * Public navigation placeholder (PRD §5.3): no more than 7 top-level
 * items on desktop; related links grouped under dropdowns. The SPMB link
 * is rendered as a visually distinct CTA in the header template rather
 * than a menu item.
 *
 * PLACEHOLDER STRUCTURE — admins edit labels, order, and destinations in
 * the CMS (PRD §8.7) before launch.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['label' => 'Beranda', 'url' => '/', 'children' => []],
            ['label' => 'Profil', 'url' => '/profil', 'children' => [
                ['label' => 'Sejarah', 'url' => '/profil/sejarah'],
                ['label' => 'Visi & Misi', 'url' => '/profil/visi-misi'],
                ['label' => 'Identitas Sekolah', 'url' => '/profil/identitas'],
                ['label' => 'Struktur Organisasi', 'url' => '/profil/struktur'],
                ['label' => 'Guru & Staf', 'url' => '/profil/guru-staf'],
                ['label' => 'Fasilitas', 'url' => '/profil/fasilitas'],
            ]],
            ['label' => 'Keunggulan', 'url' => '/keunggulan', 'children' => []],
            ['label' => 'Program', 'url' => '/program', 'children' => []],
            ['label' => 'Prestasi', 'url' => '/prestasi', 'children' => []],
            ['label' => 'Kegiatan', 'url' => '/kegiatan', 'children' => []],
            ['label' => 'Informasi', 'url' => '#', 'children' => [
                ['label' => 'Berita', 'url' => '/berita'],
                ['label' => 'Pengumuman', 'url' => '/pengumuman'],
                ['label' => 'Galeri', 'url' => '/galeri'],
                ['label' => 'Kontak', 'url' => '/kontak'],
            ]],
        ];

        foreach ($items as $position => $item) {
            $parent = MenuItem::updateOrCreate(
                ['label' => $item['label'], 'parent_id' => null],
                [
                    'url' => $item['url'],
                    'position' => $position,
                    'is_visible' => true,
                    'target' => '_self',
                ]
            );

            foreach ($item['children'] as $childPosition => $child) {
                MenuItem::updateOrCreate(
                    ['label' => $child['label'], 'parent_id' => $parent->getKey()],
                    [
                        'url' => $child['url'],
                        'position' => $childPosition,
                        'is_visible' => true,
                        'target' => '_self',
                    ]
                );
            }
        }
    }
}
