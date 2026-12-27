<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/**
 * Signed, time-limited preview links for authorized reviewers (PRD §7.4).
 *
 * Unpublished content must never be publicly shareable; preview URLs are
 * generated with a short-lived signature. Only content that passes the
 * workflow (draft through published) may be previewed.
 */
class PreviewController extends Controller
{
    /** @var array<string, class-string<Model>> */
    private const TYPES = [
        'kegiatan' => Activity::class,
        'berita' => Post::class,
        'pengumuman' => Announcement::class,
        'prestasi' => Achievement::class,
        'program' => Program::class,
        'halaman' => Page::class,
        'galeri' => Gallery::class,
    ];

    public function show(Request $request, string $type, int $id): View
    {
        $model = self::TYPES[$type] ?? throw abort(404);

        /** @var Model $item */
        $item = $model::query()->findOrFail($id);

        return view('public.preview', [
            'type' => $type,
            'item' => $item,
        ]);
    }

    /**
     * Build a signed preview URL for an unpublished content item.
     */
    public static function urlFor(string $type, int $id, ?\DateTimeInterface $expiresAt = null): string
    {
        return URL::temporarySignedRoute(
            'preview.show',
            $expiresAt ?? now()->addHours(24),
            ['type' => $type, 'id' => $id],
        );
    }
}
