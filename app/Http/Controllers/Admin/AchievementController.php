<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AchievementLevel;
use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\AchievementFormRequest;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Media;
use App\Models\Program;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Achievement admin manager (PRD §6.6, §8.3): structured achievement
 * records with level, organizer, evidence, and verification status.
 * Rank labels must be accurate; personal identifiers stay minimal.
 */
class AchievementController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Achievement::class;
    }

    public function index(Request $request): View
    {
        $achievements = Achievement::query()
            ->with('category', 'evidence')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('level'), fn ($query) => $query->where('level', $request->string('level')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.achievements.index', [
            'achievements' => $achievements,
            'statuses' => ContentStatus::cases(),
            'levels' => AchievementLevel::cases(),
            'selectedStatus' => $request->string('status')->value(),
            'selectedLevel' => $request->string('level')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Achievement);

        return view('admin.achievements.create', [
            'categories' => Category::query()->ofType('achievement')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
            'activities' => Activity::query()->orderBy('title')->get(['id', 'title']),
            'programs' => Program::query()->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function store(AchievementFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Achievement::class, $data['title'], null, $data['slug'] ?? null);

        $achievement = Achievement::create($data);

        $auditLogger->log('content.created', $achievement);

        return redirect()
            ->route('admin.content.achievements.edit', $achievement)
            ->with('success', 'Prestasi baru dibuat.');
    }

    public function show(Achievement $achievement): View
    {
        $this->authorizeContent('view', $achievement);

        return view('admin.achievements.show', [
            'achievement' => $achievement->load('category', 'evidence', 'relatedActivity', 'relatedProgram', 'verifier'),
        ]);
    }

    public function edit(Achievement $achievement): View
    {
        $this->authorizeContent('update', $achievement);

        return view('admin.achievements.edit', [
            'achievement' => $achievement->load('category', 'evidence'),
            'categories' => Category::query()->ofType('achievement')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
            'activities' => Activity::query()->orderBy('title')->get(['id', 'title']),
            'programs' => Program::query()->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function update(AchievementFormRequest $request, Achievement $achievement, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $achievement);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Achievement::class, $data['title'], $achievement->getKey(), $data['slug'] ?? null);

        $achievement->update($data);

        $auditLogger->log('content.updated', $achievement);

        return back()->with('success', 'Prestasi diperbarui.');
    }

    public function destroy(Achievement $achievement, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $achievement);

        $achievement->delete();

        $auditLogger->log('content.deleted', $achievement);

        return redirect()
            ->route('admin.content.achievements.index')
            ->with('success', 'Prestasi diarsipkan (soft delete).');
    }
}
