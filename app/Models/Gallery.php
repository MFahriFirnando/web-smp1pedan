<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\GalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Photo & video albums (PRD §6.9, §10.1). Gallery items can be linked to
 * an activity, program, achievement, or news article via categories and
 * related content; images need editable alt text or a decorative mark.
 */
class Gallery extends Model
{
    /** @use HasFactory<GalleryFactory> */
    use HasContentWorkflow, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'event_date',
        'cover_media_id',
        'description',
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
            'event_date' => 'date',
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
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
     * Ordered album media (PRD §6.9): responsive grid, captions, lightbox.
     *
     * @return HasMany<GalleryItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order');
    }
}
