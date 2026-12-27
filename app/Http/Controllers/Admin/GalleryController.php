<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryFormRequest;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gallery admin manager (PRD §6.9, §8.3): albums with ordered media
 * items, editable captions, and an admin-chosen cover. Images need
 * alt text or a decorative mark for accessibility.
 */
class GalleryController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Gallery::class;
    }

    public function index(Request $request): View
    {
        $galleries = Gallery::query()
            ->with('cover')
            ->withCount('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'statuses' => ContentStatus::cases(),
            'selectedStatus' => $request->string('status')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Gallery);

        return view('admin.galleries.create', [
            'categories' => Category::query()->ofType('gallery')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function store(GalleryFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Gallery::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $items = $data['items'] ?? [];
        unset($data['items']);

        $gallery = Gallery::create($data);

        $this->syncItems($gallery, $items);

        $auditLogger->log('content.created', $gallery);

        return redirect()
            ->route('admin.content.galleries.edit', $gallery)
            ->with('success', 'Album galeri baru dibuat.');
    }

    public function show(Gallery $gallery): View
    {
        $this->authorizeContent('view', $gallery);

        return view('admin.galleries.show', [
            'gallery' => $gallery->load('category', 'cover', 'items.media', 'author'),
        ]);
    }

    public function edit(Gallery $gallery): View
    {
        $this->authorizeContent('update', $gallery);

        return view('admin.galleries.edit', [
            'gallery' => $gallery->load('category', 'cover', 'items.media'),
            'categories' => Category::query()->ofType('gallery')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function update(GalleryFormRequest $request, Gallery $gallery, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $gallery);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Gallery::class, $data['title'], $gallery->getKey(), $data['slug'] ?? null);

        $items = $data['items'] ?? [];
        unset($data['items']);

        $gallery->update($data);

        $this->syncItems($gallery, $items);

        $auditLogger->log('content.updated', $gallery);

        return back()->with('success', 'Album galeri diperbarui.');
    }

    public function destroy(Gallery $gallery, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $gallery);

        $gallery->delete();

        $auditLogger->log('content.deleted', $gallery);

        return redirect()
            ->route('admin.content.galleries.index')
            ->with('success', 'Album galeri diarsipkan (soft delete).');
    }

    /**
     * Replace the album's ordered media items.
     *
     * @param  array<int, array{media_id: int, caption?: string|null}>  $items
     */
    private function syncItems(Gallery $gallery, array $items): void
    {
        $gallery->items()->delete();

        foreach ($items as $index => $item) {
            $gallery->items()->create([
                'media_id' => $item['media_id'],
                'caption' => $item['caption'] ?? null,
                'sort_order' => $index,
            ]);
        }
    }
}
