<?php

namespace App\Models;

use App\Enums\MediaVisibility;
use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * Central media library metadata (PRD §8.6, §10.1). Uploads are validated
 * for extension, MIME type, file signature, size, and image dimensions;
 * filenames are generated server-side and never taken from the user
 * (PRD §12.5).
 */
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'disk',
        'path',
        'name',
        'mime_type',
        'size',
        'width',
        'height',
        'alt_text',
        'caption',
        'credit',
        'visibility',
        'collection',
        'uploader_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'visibility' => MediaVisibility::class,
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    /**
     * Public URL for library display. Private and draft-only media are
     * never exposed through public storage URLs (PRD §12.5).
     */
    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    #[Scope]
    protected function publiclyVisible(Builder $query): Builder
    {
        return $query->where('visibility', MediaVisibility::Public->value);
    }
}
