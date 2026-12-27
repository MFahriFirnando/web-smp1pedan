<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Normalized, collision-safe slugs (PRD §10.2): slugs must be stable,
 * unique, and URL-friendly. When a slug is taken, a numeric suffix is
 * appended until it is unique.
 */
class UniqueSlug
{
    /**
     * @param  class-string<Model>  $model
     */
    public static function for(string $model, string $title, ?int $ignoreId = null, ?string $preferred = null): string
    {
        $base = Str::slug($preferred ?? $title) ?: 'konten';

        $table = (new $model)->getTable();

        $slug = $base;
        $suffix = 2;

        while (DB::table($table)
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
