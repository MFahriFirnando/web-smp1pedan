<?php

namespace App\Enums;

/**
 * Priority label of an official announcement (PRD §6.8).
 */
enum AnnouncementPriority: string
{
    case Normal = 'normal';
    case Important = 'important';
    case Urgent = 'urgent';

    /** Indonesian label for the admin interface (PRD §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Biasa',
            self::Important => 'Penting',
            self::Urgent => 'Mendesak',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
