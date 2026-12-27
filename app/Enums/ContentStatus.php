<?php

namespace App\Enums;

/**
 * Editorial content lifecycle shared by every content type (PRD §9.1):
 *
 * Draft → In Review → Approved → Scheduled → Published → Archived
 *   ↘ Needs Changes (reviewer returned content to the author)
 * Published → Unpublished (retained in the CMS) → Draft or Archived
 */
enum ContentStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case NeedsChanges = 'needs_changes';
    case Approved = 'approved';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Unpublished = 'unpublished';
    case Archived = 'archived';

    /** Indonesian label for the admin interface (PRD §9.1, §11.7). */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::InReview => 'Dalam Tinjauan',
            self::NeedsChanges => 'Perlu Perubahan',
            self::Approved => 'Disetujui',
            self::Scheduled => 'Terjadwal',
            self::Published => 'Terbit',
            self::Unpublished => 'Tidak Tayang',
            self::Archived => 'Arsip',
        };
    }

    /**
     * Restrained badge styling. Status is represented by both a text label
     * and a colour — never colour alone (PRD §11.6).
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
            self::InReview => 'bg-sky-100 text-sky-800 ring-1 ring-sky-200',
            self::NeedsChanges => 'bg-amber-100 text-amber-800 ring-1 ring-amber-200',
            self::Approved => 'bg-indigo-100 text-indigo-800 ring-1 ring-indigo-200',
            self::Scheduled => 'bg-violet-100 text-violet-800 ring-1 ring-violet-200',
            self::Published => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
            self::Unpublished => 'bg-zinc-200 text-zinc-700 ring-1 ring-zinc-300',
            self::Archived => 'bg-stone-200 text-stone-600 ring-1 ring-stone-300',
        };
    }

    /** @return array<int, string> */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }
}
