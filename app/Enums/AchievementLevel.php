<?php

namespace App\Enums;

/**
 * Achievement level used for filtering the achievement archive
 * (PRD §6.6): school, district, province, national, international.
 */
enum AchievementLevel: string
{
    case School = 'school';
    case District = 'district';
    case Province = 'province';
    case National = 'national';
    case International = 'international';

    /** Indonesian label for the admin interface (PRD §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::School => 'Tingkat Sekolah',
            self::District => 'Tingkat Kecamatan/Kabupaten',
            self::Province => 'Tingkat Provinsi',
            self::National => 'Tingkat Nasional',
            self::International => 'Tingkat Internasional',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
