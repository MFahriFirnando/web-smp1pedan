<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

/**
 * School profile placeholder (PRD §6.3, §2.4).
 *
 * PLACEHOLDER DATA — nothing here is a verified school fact:
 * - verified_at stays NULL until an authorized school representative
 *   confirms the data.
 * - Unknown fields are left NULL rather than invented.
 * The public site shows a "belum terverifikasi" marker while verified_at
 * is NULL.
 */
class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::query()->firstOrCreate(
            [],
            [
                'official_name' => 'SMP Negeri 1 Pedan',
                'tagline' => null, // menunggu sekolah menyetujui tagline
                'address' => null,
                'phone' => null,
                'email' => null,
                'principal_name' => null,
                'principal_message' => null,
                'verified_at' => null,
            ]
        );
    }
}
