<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\PageType;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\PageFormRequest;
use App\Models\Page;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Page & section admin manager (PRD §8.3 Pages): structured pages edited
 * with controlled section templates rather than arbitrary HTML. SPMB and
 * privacy pages are included; sections render on the public site.
 */
class PageController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Page::class;
    }

    /**
     * Section types available to editors (PRD §10.2): typed payloads
     * instead of raw HTML blobs.
     */
    public const SECTION_TYPES = [
        'hero' => 'Bagian Hero',
        'introduction' => 'Pengantar',
        'advantage' => 'Keunggulan',
        'spmb_cta' => 'Ajakan SPMB',
        'timeline' => 'Linimasa',
        'faq' => 'Tanya Jawab',
        'contact' => 'Kontak',
        'gallery' => 'Galeri',
    ];

    public function index(Request $request): View
    {
        $pages = Page::query()
            ->withCount('sections')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('type'), fn ($query) => $query->where('page_type', $request->string('type')))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'statuses' => ContentStatus::cases(),
            'types' => PageType::cases(),
            'selectedStatus' => $request->string('status')->value(),
            'selectedType' => $request->string('type')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Page);

        return view('admin.pages.create', [
            'types' => PageType::cases(),
            'sectionTypes' => self::SECTION_TYPES,
        ]);
    }

    public function store(PageFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Page::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $page = Page::create($data);

        $auditLogger->log('content.created', $page);

        return redirect()
            ->route('admin.content.pages.edit', $page)
            ->with('success', 'Halaman baru dibuat.');
    }

    public function show(Page $page): View
    {
        $this->authorizeContent('view', $page);

        return view('admin.pages.show', [
            'page' => $page->load('sections', 'author'),
            'sectionTypes' => self::SECTION_TYPES,
        ]);
    }

    public function edit(Page $page): View
    {
        $this->authorizeContent('update', $page);

        return view('admin.pages.edit', [
            'page' => $page->load('sections'),
            'types' => PageType::cases(),
            'sectionTypes' => self::SECTION_TYPES,
        ]);
    }

    public function update(PageFormRequest $request, Page $page, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $page);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Page::class, $data['title'], $page->getKey(), $data['slug'] ?? null);

        $page->update($data);

        $auditLogger->log('content.updated', $page);

        return back()->with('success', 'Halaman diperbarui.');
    }

    public function destroy(Page $page, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $page);

        $page->delete();

        $auditLogger->log('content.deleted', $page);

        return redirect()
            ->route('admin.content.pages.index')
            ->with('success', 'Halaman diarsipkan (soft delete).');
    }
}
