<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public news pages (PRD §6.8): editorial posts with categories, tags,
 * author, cover image, and related content.
 */
class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->published()
            ->with('cover', 'category')
            ->when($request->filled('category'), fn ($query) => $query->whereHas(
                'category',
                fn ($q) => $q->where('slug', $request->string('category'))
            ))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('public.posts.index', [
            'posts' => $posts,
            'categories' => Category::query()->ofType('post')->orderBy('name')->get(),
            'selectedCategory' => $request->string('category')->value(),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === ContentStatus::Published, 404);

        return view('public.posts.show', [
            'post' => $post->load('cover', 'category', 'author', 'tags'),
            'related' => Post::query()
                ->published()
                ->where('id', '!=', $post->id)
                ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
                ->latest('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
