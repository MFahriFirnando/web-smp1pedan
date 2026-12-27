<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostFormRequest;
use App\Models\Category;
use App\Models\Media;
use App\Models\Post;
use App\Services\AuditLogger;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * News admin manager (PRD §8.3 News): editorial posts with categories,
 * tags, author, cover image, body, and SEO metadata.
 */
class PostController extends Controller
{
    use HandlesContentWorkflow;

    /**
     * @return class-string<Model>
     */
    protected function workflowContentModel(): string
    {
        return Post::class;
    }

    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with('category', 'cover')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'statuses' => ContentStatus::cases(),
            'selectedStatus' => $request->string('status')->value(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeContent('create', new Post);

        return view('admin.posts.create', [
            'categories' => Category::query()->ofType('post')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function store(PostFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Post::class, $data['title'], null, $data['slug'] ?? null);
        $data['author_id'] = auth('admin')->id();

        $this->attachTags($data);

        $post = Post::create($data);

        if (! empty($data['tag_ids'])) {
            $post->tags()->sync($data['tag_ids']);
        }

        $auditLogger->log('content.created', $post);

        return redirect()
            ->route('admin.content.news.edit', $post)
            ->with('success', 'Berita baru dibuat.');
    }

    public function show(Post $post): View
    {
        $this->authorizeContent('view', $post);

        return view('admin.posts.show', [
            'post' => $post->load('category', 'cover', 'author', 'tags'),
        ]);
    }

    public function edit(Post $post): View
    {
        $this->authorizeContent('update', $post);

        return view('admin.posts.edit', [
            'post' => $post->load('category', 'cover', 'tags'),
            'categories' => Category::query()->ofType('post')->orderBy('name')->get(),
            'media' => Media::query()->publiclyVisible()->orderBy('name')->get(),
        ]);
    }

    public function update(PostFormRequest $request, Post $post, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('update', $post);

        $data = $request->validated();

        $data['slug'] = UniqueSlug::for(Post::class, $data['title'], $post->getKey(), $data['slug'] ?? null);

        $this->attachTags($data);

        $post->update($data);

        if (! empty($data['tag_ids'])) {
            $post->tags()->sync($data['tag_ids']);
        }

        $auditLogger->log('content.updated', $post);

        return back()->with('success', 'Berita diperbarui.');
    }

    public function destroy(Post $post, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorizeContent('delete', $post);

        $post->delete();

        $auditLogger->log('content.deleted', $post);

        return redirect()
            ->route('admin.content.news.index')
            ->with('success', 'Berita diarsipkan (soft delete).');
    }

    /**
     * Store comma-separated tags as categories with content_type "tag".
     */
    private function attachTags(array &$data): void
    {
        $tags = collect(explode(',', $data['tags'] ?? ''))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->unique()
            ->values();

        unset($data['tags']);

        if ($tags->isEmpty()) {
            return;
        }

        $tagIds = $tags->map(function ($tag) {
            return Category::firstOrCreate(
                ['slug' => Str::slug($tag), 'content_type' => 'tag'],
                ['name' => $tag],
            )->getKey();
        })->all();

        // Persist after the model exists via the parent caller.
        $data['tag_ids'] = $tagIds;
    }
}
