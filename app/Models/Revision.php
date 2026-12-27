<?php

namespace App\Models;

use Database\Factories\RevisionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Content change history (PRD §9.3, §10.1): who changed what and when.
 * Admins can inspect history, compare revisions, and restore a previous
 * version. Revision history must not expose private drafts to public
 * visitors.
 */
class Revision extends Model
{
    /** @use HasFactory<RevisionFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'content_type',
        'content_id',
        'version',
        'payload',
        'changed_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'version' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    /**
     * Resolve the content model a revision belongs to.
     *
     * @return class-string<Model>|null
     */
    public static function contentClass(string $contentType): ?string
    {
        $map = [
            'Activity' => Activity::class,
            'Post' => Post::class,
            'Announcement' => Announcement::class,
            'Achievement' => Achievement::class,
            'Program' => Program::class,
            'Page' => Page::class,
            'Gallery' => Gallery::class,
        ];

        return $map[$contentType] ?? null;
    }
}
