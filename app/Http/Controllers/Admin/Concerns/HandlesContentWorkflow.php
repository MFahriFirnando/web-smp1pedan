<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;

/**
 * Shared workflow handling for admin content controllers (PRD §9.1):
 *
 * Draft → In Review → Approved → Scheduled → Published → Archived
 *   ↘ Needs Changes (reviewer returned content to the author)
 * Published → Unpublished (retained in the CMS) → Draft or Archived
 *
 * The workflow routes pass the content id as a string route parameter;
 * each using controller declares its content model via
 * workflowContentModel() so the trait stays generic.
 */
trait HandlesContentWorkflow
{
    /**
     * Contributor submits a draft for editorial check.
     */
    public function submit(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('update', $model);

        $model->submitForReview();

        $auditLogger->log('content.submitted', $model);

        return back()->with('success', 'Konten dikirim untuk tinjauan editorial.');
    }

    /**
     * Editor approves reviewed content for publication.
     */
    public function approve(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('approve', $model);

        $model->approve();

        $auditLogger->log('content.approved', $model);

        return back()->with('success', 'Konten disetujui untuk publikasi.');
    }

    /**
     * Reviewer returns content to the author (Needs Changes).
     */
    public function requestChanges(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('update', $model);

        $model->requestChanges();

        $auditLogger->log('content.changes_requested', $model);

        return back()->with('success', 'Konten dikembalikan ke penulis untuk perbaikan.');
    }

    /**
     * Publish content now or on its scheduled time.
     */
    public function publish(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('publish', $model);

        if ($model->scheduled_for !== null && $model->scheduled_for->isFuture()) {
            $model->scheduleFor($model->scheduled_for);

            $auditLogger->log('content.scheduled', $model, [
                'scheduled_for' => $model->scheduled_for->toIso8601String(),
            ]);

            return back()->with('success', 'Konten dijadwalkan untuk '.$model->scheduled_for->translatedFormat('d F Y H:i').' WIB.');
        }

        $model->publish();

        $auditLogger->log('content.published', $model);

        return back()->with('success', 'Konten diterbitkan.');
    }

    /**
     * Remove from public view but retain in the CMS.
     */
    public function unpublish(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('publish', $model);

        $model->unpublish();

        $auditLogger->log('content.unpublished', $model);

        return back()->with('success', 'Konten tidak tayang di situs publik.');
    }

    /**
     * Retain as historical content.
     */
    public function archive(string $content, AuditLogger $auditLogger): RedirectResponse
    {
        $model = $this->resolveWorkflowContent($content);

        $this->authorizeContent('update', $model);

        $model->archive();

        $auditLogger->log('content.archived', $model);

        return back()->with('success', 'Konten diarsipkan.');
    }

    /**
     * Resolve the workflow content model from its route parameter.
     */
    private function resolveWorkflowContent(string $id): Model
    {
        return $this->workflowContentModel()::query()->findOrFail($id);
    }

    /**
     * The content model managed by the using controller. Controllers
     * using this trait must override it with their concrete model.
     *
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Model::class;
    }

    /**
     * Server-side authorization check: front-end visibility is never a
     * security boundary (PRD §12.3).
     */
    private function authorizeContent(string $ability, Model $content): void
    {
        $user = auth('admin')->user();

        abort_if($user === null, 403, 'Anda harus masuk sebagai administrator.');

        abort_unless(
            $user->can($ability, $content),
            403,
            'Anda tidak memiliki izin untuk tindakan ini.'
        );
    }
}
