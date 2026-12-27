<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Activity reports / events (PRD §6.7, §7, §10.1). One published activity
 * automatically appears in the activity archive, the homepage latest-
 * activity module, and its shareable detail URL — no manual duplication
 * (PRD §7 critical requirement).
 */
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasContentWorkflow, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'body',
        'category_id',
        'event_start_at',
        'event_end_at',
        'location',
        'organizer',
        'cover_media_id',
        'status',
        'seo_title',
        'seo_description',
        'is_featured',
        'author_id',
        'reviewer_id',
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
            'event_start_at' => 'datetime',
            'event_end_at' => 'datetime',
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Optional tags (PRD §7.3): categories with content_type "tag".
     *
     * @return BelongsToMany<Category, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'taggables', 'taggable_id', 'tag_id')
            ->wherePivot('taggable_type', static::class);
    }

    /** Public listing: newest events first, stable tie-breaker. */
    #[Scope]
    protected function upcoming(Builder $query): Builder
    {
        return $query->whereNotNull('event_start_at')
            ->where('event_start_at', '>=', now());
    }

    /** Public listing: completed activity reports. */
    #[Scope]
    protected function completed(Builder $query): Builder
    {
        return $query->whereNotNull('event_start_at')
            ->where('event_start_at', '<', now());
    }
}
