<?php

namespace App\Models;

use App\Enums\AchievementLevel;
use App\Enums\ContentStatus;
use App\Models\Concerns\HasContentWorkflow;
use Database\Factories\AchievementFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Structured achievement records (PRD §6.6, §10.1) — not free-text news,
 * so filters and credible proof of school performance are possible.
 * Rank labels must be accurate; participation must not be converted into
 * an unverified award (PRD §6.6).
 */
class Achievement extends Model
{
    /** @use HasFactory<AchievementFactory> */
    use HasContentWorkflow, HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'recipient',
        'category_id',
        'event_name',
        'organizer',
        'level',
        'award_rank',
        'achieved_on',
        'year',
        'description',
        'evidence_media_id',
        'related_activity_id',
        'related_program_id',
        'verified_by',
        'verification_status',
        'is_featured',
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
            'level' => AchievementLevel::class,
            'achieved_on' => 'date',
            'year' => 'integer',
            'is_featured' => 'boolean',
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
    public function evidence(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'evidence_media_id');
    }

    /**
     * @return BelongsTo<Activity, $this>
     */
    public function relatedActivity(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'related_activity_id');
    }

    /**
     * @return BelongsTo<Program, $this>
     */
    public function relatedProgram(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'related_program_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    /** Featured achievements may appear on the homepage (PRD §6.6). */
    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
