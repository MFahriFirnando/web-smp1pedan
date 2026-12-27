<?php

namespace App\Models;

use App\Enums\AnnouncementPriority;
use App\Enums\ContentStatus;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Official time-bound announcements (PRD §6.8, §10.1). Expired notices
 * automatically leave current announcement areas and move to the archive
 * (PUB-008, AC-009): effective_at / expires_at drive current vs archive.
 */
class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasContentWorkflow, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'body',
        'priority',
        'audience',
        'effective_at',
        'expires_at',
        'attachment_media_id',
        'status',
        'seo_title',
        'seo_description',
        'author_id',
        'published_at',
        'scheduled_for',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'priority' => AnnouncementPriority::class,
            'effective_at' => 'datetime',
            'expires_at' => 'datetime',
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function attachment(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'attachment_media_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /** Currently effective, published notices (PRD §6.8). */
    #[Scope]
    protected function current(Builder $query): Builder
    {
        return $query->published()
            ->where(function (Builder $query) {
                $query->whereNull('effective_at')
                    ->orWhere('effective_at', '<=', now());
            })
            ->where(function (Builder $query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /** Notices that have passed their expiry date (archive area). */
    #[Scope]
    protected function expired(Builder $query): Builder
    {
        return $query->published()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());
    }
}
