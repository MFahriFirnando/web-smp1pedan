<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Site settings placeholder (PRD §8.7): school name, approved tagline,
 * default SEO values, timezone display, contact mailbox, and social
 * profiles. Unknown values stay NULL rather than invented; admins edit
 * them in the CMS and changes are logged.
 */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'school_name' => 'SMP Negeri 1 Pedan',
            'tagline' => null, // menunggu tagline yang disetujui sekolah
            'timezone' => 'Asia/Jakarta',
            'site_title' => 'SMP Negeri 1 Pedan',
            'site_description' => null, // menunggu deskripsi resmi sekolah
            'contact_email' => null, // menunggu alamat email resmi sekolah
            'contact_phone' => null, // menunggu nomor telepon resmi sekolah
            'address' => null, // menunggu alamat resmi sekolah
            'social_facebook' => null,
            'social_instagram' => null,
            'social_youtube' => null,
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::put($key, $value, 'general');
        }
    }
}
