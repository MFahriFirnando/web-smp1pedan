<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementFormRequest;
use App\Models\Announcement;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Announcement admin manager (PRD §6.8, §8.3): time-bound official
 * notices with priority, effective/expiry dates, audience, and
 * attachment. Expired notices leave current areas automatically.
 */
class AnnouncementController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Announcement::class;
    }

    public function index(Request $request): View
    {
        $announcements = Announcement::query()
            ->with('attachment')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'statuses' => ContentStatus::cases(),
            'selectedStatus' => $request->string('status')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Announcement);

        return view('admin.announcements.create', [
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function store(AnnouncementFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Announcement::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $announcement = Announcement::create($data);

        $auditLogger->log('content.created', $announcement);

        return redirect()
            ->route('admin.content.announcements.edit', $announcement)
            ->with('success', 'Pengumuman baru dibuat.');
    }

    public function show(Announcement $announcement): View
    {
        $this->authorizeContent('view', $announcement);

        return view('admin.announcements.show', [
            'announcement' => $announcement->load('attachment', 'author'),
        ]);
    }

    public function edit(Announcement $announcement): View
    {
        $this->authorizeContent('update', $announcement);

        return view('admin.announcements.edit', [
            'announcement' => $announcement->load('attachment'),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function update(AnnouncementFormRequest $request, Announcement $announcement, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $announcement);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Announcement::class, $data['title'], $announcement->getKey(), $data['slug'] ?? null);

        $announcement->update($data);

        $auditLogger->log('content.updated', $announcement);

        return back()->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $announcement);

        $announcement->delete();

        $auditLogger->log('content.deleted', $announcement);

        return redirect()
            ->route('admin.content.announcements.index')
            ->with('success', 'Pengumuman diarsipkan (soft delete).');
    }
}
