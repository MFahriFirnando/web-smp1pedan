<?php

namespace App\Enums;

/**
 * Media visibility in the library (PRD §8.6, §12.5): private documents
 * and draft-only media must never be exposed through public storage URLs.
 */
enum MediaVisibility: string
{
    case Public = 'public';
    case Private = 'private';
    case Draft = 'draft';

    /** Indonesian label for the admin interface (PRD §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::Public => 'Publik',
            self::Private => 'Privat',
            self::Draft => 'Draf',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
