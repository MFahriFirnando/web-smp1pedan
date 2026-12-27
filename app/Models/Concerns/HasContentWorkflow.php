<?php

namespace App\Models\Concerns;

use App\Enums\ContentStatus;
use App\Models\Revision;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Editorial lifecycle shared by every content type (PRD §9.1):
 *
 * Draft → In Review → Approved → Scheduled → Published → Archived
 *   ↘ Needs Changes (reviewer returned content to the author)
 * Published → Unpublished (retained in the CMS) → Draft or Archived
 *
 * Content status stays separate from visibility/featured flags
 * (PRD §10.2), and edits to published content create revision records
 * (PRD §9.2, §9.3).
 */
trait HasContentWorkflow
{
    /**
     * Allowed next actions per status (PRD §9.1 status table).
     *
     * @var array<string, array<int, string>>
     */
    public const WORKFLOW_TRANSITIONS = [
        ContentStatus::Draft->value => [
            ContentStatus::InReview->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::InReview->value => [
            ContentStatus::Approved->value,
            ContentStatus::NeedsChanges->value,
            ContentStatus::Draft->value,
        ],
        ContentStatus::NeedsChanges->value => [
            ContentStatus::InReview->value,
            ContentStatus::Draft->value,
        ],
        ContentStatus::Approved->value => [
            ContentStatus::Scheduled->value,
            ContentStatus::Published->value,
        ],
        ContentStatus::Scheduled->value => [
            ContentStatus::Published->value,
            ContentStatus::Approved->value,
        ],
        ContentStatus::Published->value => [
            ContentStatus::Unpublished->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::Unpublished->value => [
            ContentStatus::Draft->value,
            ContentStatus::Published->value,
            ContentStatus::Archived->value,
        ],
        ContentStatus::Archived->value => [
            ContentStatus::Published->value,
            ContentStatus::Draft->value,
        ],
    ];

    public function canTransitionTo(ContentStatus $status): bool
    {
        return in_array(
            $status->value,
            self::WORKFLOW_TRANSITIONS[$this->status->value] ?? [],
            true
        );
    }

    public function transitionTo(ContentStatus $status): static
    {
        abort_unless(
            $this->canTransitionTo($status),
            422,
            "Transisi dari status {$this->status->label()} ke {$status->label()} tidak diizinkan."
        );

        $this->status = $status;
        $this->save();

        return $this;
    }

    /** Contributor submits a draft for editorial check. */
    public function submitForReview(): static
    {
        return $this->transitionTo(ContentStatus::InReview);
    }

    /** Editor approves reviewed content for publication. */
    public function approve(): static
    {
        return $this->transitionTo(ContentStatus::Approved);
    }

    /** Reviewer returns content to the author (Needs Changes). */
    public function requestChanges(): static
    {
        return $this->transitionTo(ContentStatus::NeedsChanges);
    }

    /** Schedule publication for a future time (Asia/Jakarta). */
    public function scheduleFor(Carbon $when): static
    {
        $this->scheduled_for = $when;

        return $this->transitionTo(ContentStatus::Scheduled);
    }

    /** Publish now: sets the publication timestamp and goes live. */
    public function publish(): static
    {
        $this->published_at = $this->published_at ?? now();

        return $this->transitionTo(ContentStatus::Published);
    }

    /** Remove from public view but retain in the CMS. */
    public function unpublish(): static
    {
        return $this->transitionTo(ContentStatus::Unpublished);
    }

    /** Retain as historical content. */
    public function archive(): static
    {
        return $this->transitionTo(ContentStatus::Archived);
    }

    /** Restore archived content to the public website. */
    public function restoreFromArchive(): static
    {
        return $this->transitionTo(ContentStatus::Published);
    }

    /**
     * Public visibility scope: only published content is visible to
     * visitors (PUB-008). Admin queries use the unscoped model.
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value);
    }

    /**
     * Record a revision whenever published content changes (PRD §9.2,
     * §9.3). Revisions keep who changed what and when.
     */
    public function recordRevision(): Revision
    {
        $version = (int) Revision::where('content_type', class_basename(static::class))
            ->where('content_id', $this->getKey())
            ->max('version') + 1;

        return Revision::create([
            'content_type' => class_basename(static::class),
            'content_id' => $this->getKey(),
            'version' => $version,
            'payload' => $this->attributesToArray(),
            'changed_by' => Auth::id(),
        ]);
    }

    protected static function bootHasContentWorkflow(): void
    {
        static::updated(function ($model) {
            /** @var self $model */
            if ($model->status === ContentStatus::Published) {
                $model->recordRevision();
            }
        });
    }
}
