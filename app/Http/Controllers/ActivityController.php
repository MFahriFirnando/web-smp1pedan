<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public activity archive and detail (PRD §6.7, §7): one published
 * activity automatically appears in the archive and on the homepage
 * (PRD §7 critical requirement) — no manual duplication.
 */
class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $upcoming = Activity::query()
            ->published()
            ->upcoming()
            ->with('cover', 'category')
            ->orderBy('event_start_at')
            ->limit(3)
            ->get();

        $completed = Activity::query()
            ->published()
            ->completed()
            ->with('cover', 'category')
            ->latest('event_start_at')
            ->paginate(12, ['*'], 'page', 1)
            ->withQueryString();

        return view('public.activities.index', [
            'upcoming' => $upcoming,
            'completed' => $completed,
        ]);
    }

    public function show(Activity $activity): View
    {
        abort_unless($activity->status === ContentStatus::Published, 404);

        return view('public.activities.show', [
            'activity' => $activity->load('cover', 'category', 'author'),
            'related' => Activity::query()
                ->published()
                ->where('id', '!=', $activity->id)
                ->when($activity->category_id, fn ($query) => $query->where('category_id', $activity->category_id))
                ->latest('event_start_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
