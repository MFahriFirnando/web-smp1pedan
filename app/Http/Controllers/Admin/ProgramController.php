<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\ProgramPhase;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramFormRequest;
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
 * Program admin manager (PRD §6.5, §8.3): objective, audience, schedule,
 * outcomes, and the delivery phase (active vs historical) — separate
 * from the editorial workflow status.
 */
class ProgramController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Program::class;
    }

    public function index(Request $request): View
    {
        $programs = Program::query()
            ->with('category', 'cover')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('phase'), fn ($query) => $query->where('phase', $request->string('phase')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'statuses' => ContentStatus::cases(),
            'phases' => ProgramPhase::cases(),
            'selectedStatus' => $request->string('status')->value(),
            'selectedPhase' => $request->string('phase')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Program);

        return view('admin.programs.create', [
            'categories' => Category::query()->ofType('program')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function store(ProgramFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Program::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $program = Program::create($data);

        $auditLogger->log('content.created', $program);

        return redirect()
            ->route('admin.content.programs.edit', $program)
            ->with('success', 'Program baru dibuat.');
    }

    public function show(Program $program): View
    {
        $this->authorizeContent('view', $program);

        return view('admin.programs.show', [
            'program' => $program->load('category', 'cover', 'author'),
        ]);
    }

    public function edit(Program $program): View
    {
        $this->authorizeContent('update', $program);

        return view('admin.programs.edit', [
            'program' => $program->load('category', 'cover'),
            'categories' => Category::query()->ofType('program')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function update(ProgramFormRequest $request, Program $program, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $program);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Program::class, $data['title'], $program->getKey(), $data['slug'] ?? null);

        $program->update($data);

        $auditLogger->log('content.updated', $program);

        return back()->with('success', 'Program diperbarui.');
    }

    public function destroy(Program $program, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $program);

        $program->delete();

        $auditLogger->log('content.deleted', $program);

        return redirect()
            ->route('admin.content.programs.index')
            ->with('success', 'Program diarsipkan (soft delete).');
    }
}
