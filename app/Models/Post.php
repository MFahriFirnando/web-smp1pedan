<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * News articles (PRD §6.8, §10.1): editorial posts with title, summary,
 * body, cover image, author, category, tags, and related links.
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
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
        'cover_media_id',
        'author_id',
        'status',
        'seo_title',
        'seo_description',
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
     * Optional tags (PRD §8.3 News).
     *
     * @return BelongsToMany<Category, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'taggables', 'taggable_id', 'tag_id')
            ->wherePivot('taggable_type', static::class);
    }
}
