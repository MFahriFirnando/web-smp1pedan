<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\ProgramPhase;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * School programs (PRD §6.5, §10.1). Records distinguish an active
 * program from a historical one via `phase`, separate from the editorial
 * workflow `status`.
 */
class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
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
        'summary',
        'description',
        'objective',
        'audience',
        'schedule',
        'outcomes',
        'phase',
        'status',
        'cover_media_id',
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
            'phase' => ProgramPhase::class,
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

    /** Programs currently in delivery (not historical). */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('phase', ProgramPhase::Active->value);
    }
}
