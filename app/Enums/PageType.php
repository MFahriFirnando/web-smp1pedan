<?php

namespace App\Enums;

/**
 * Type of a CMS page (PRD §5.1, §10.1): structured profile pages, the
 * SPMB admission hub, the privacy notice, and other custom pages.
 */
enum PageType: string
{
    case Profile = 'profile';
    case Spmb = 'spmb';
    case Privacy = 'privacy';
    case Custom = 'custom';

    /** Indonesian label for the admin interface (PRD §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::Profile => 'Profil Sekolah',
            self::Spmb => 'SPMB / Penerimaan Siswa Baru',
            self::Privacy => 'Kebijakan Privasi',
            self::Custom => 'Halaman Lain',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
