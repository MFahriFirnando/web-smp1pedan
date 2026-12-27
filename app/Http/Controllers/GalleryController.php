<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public gallery (PRD §6.9): responsive photo/video grids with editable
 * alt text or a decorative mark, lightbox preview, and admin-managed
 * captions and sort order.
 */
class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $galleries = Gallery::query()
            ->published()
            ->with('cover', 'category')
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        return view('public.galleries.index', [
            'galleries' => $galleries,
        ]);
    }

    public function show(Gallery $gallery): View
    {
        abort_unless($gallery->status === ContentStatus::Published, 404);

        return view('public.galleries.show', [
            'gallery' => $gallery->load('cover', 'category', 'items.media'),
        ]);
    }
}
