<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Enums\PageType;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Static / structured pages (PRD §5.1, §10.1): profile modules, the SPMB
 * admission hub, the privacy notice, and the homepage composition.
 */
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasContentWorkflow, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'page_type',
        'status',
        'body',
        'seo_title',
        'seo_description',
        'published_at',
        'scheduled_for',
        'author_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'page_type' => PageType::class,
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'scheduled_for' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return HasMany<PageSection, $this>
     */
    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class)->orderBy('display_order');
    }

    #[Scope]
    protected function ofType(Builder $query, PageType $pageType): Builder
    {
        return $query->where('page_type', $pageType->value);
    }
}
