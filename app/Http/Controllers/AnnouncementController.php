<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public announcements (PRD §6.8, PUB-008): time-bound official notices.
 * Expired notices automatically leave current announcement areas and move
 * to the archive — driven by effective_at / expires_at, not manual moves.
 */
class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $current = Announcement::query()
            ->current()
            ->latest('priority')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        $expired = Announcement::query()
            ->expired()
            ->latest('expires_at')
            ->limit(5)
            ->get();

        return view('public.announcements.index', [
            'current' => $current,
            'expired' => $expired,
        ]);
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === ContentStatus::Published, 404);

        return view('public.announcements.show', [
            'announcement' => $announcement->load('attachment', 'author'),
        ]);
    }
}
