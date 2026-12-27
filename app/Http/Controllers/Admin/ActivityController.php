<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityFormRequest;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Activity admin manager (PRD §7.3, §8.3): title, summary, body, event
 * dates, location, organizer, cover, category, tags, featured flag, and
 * SEO — the editorial workflow lives in the shared workflow concern.
 */
class ActivityController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Activity::class;
    }

    public function index(Request $request): View
    {
        $activities = Activity::query()
            ->with('category', 'cover')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.activities.index', [
            'activities' => $activities,
            'statuses' => ContentStatus::cases(),
            'selectedStatus' => $request->string('status')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Activity);

        return view('admin.activities.create', [
            'categories' => Category::query()->ofType('activity')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function store(ActivityFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Activity::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $activity = Activity::create($data);

        $auditLogger->log('content.created', $activity);

        return redirect()
            ->route('admin.content.activities.edit', $activity)
            ->with('success', 'Kegiatan baru dibuat.');
    }

    public function show(Activity $activity): View
    {
        $this->authorizeContent('view', $activity);

        return view('admin.activities.show', [
            'activity' => $activity->load('category', 'cover', 'author', 'reviewer'),
        ]);
    }

    public function edit(Activity $activity): View
    {
        $this->authorizeContent('update', $activity);

        return view('admin.activities.edit', [
            'activity' => $activity->load('category', 'cover', 'tags'),
            'categories' => Category::query()->ofType('activity')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function update(ActivityFormRequest $request, Activity $activity, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $activity);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Activity::class, $data['title'], $activity->getKey(), $data['slug'] ?? null);

        $activity->update($data);

        $auditLogger->log('content.updated', $activity);

        return back()->with('success', 'Kegiatan diperbarui.');
    }

    public function destroy(Activity $activity, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $activity);

        $activity->delete();

        $auditLogger->log('content.deleted', $activity);

        return redirect()
            ->route('admin.content.activities.index')
            ->with('success', 'Kegiatan diarsipkan (soft delete).');
    }
}
