<?php

namespace App\Enums;

/**
 * Delivery phase of a school program, separate from the editorial
 * workflow status (PRD §6.5): a program record must distinguish an
 * active program from a historical one.
 */
enum ProgramPhase: string
{
    case Planned = 'planned';
    case Active = 'active';
    case Completed = 'completed';
    case Paused = 'paused';
    case Archived = 'archived';

    /** Indonesian label for the admin interface (PRD §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Direncanakan',
            self::Active => 'Aktif',
            self::Completed => 'Selesai',
            self::Paused => 'Dijeda',
            self::Archived => 'Arsip',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
