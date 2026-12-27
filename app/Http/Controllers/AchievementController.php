<?php

namespace App\Http\Controllers;

use App\Enums\AchievementLevel;
use App\Enums\ContentStatus;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public achievement archive (PRD §6.6): achievements are structured
 * records with level, organizer, and year filters — not free-text news.
 * Personal identifiers are kept minimal (PRD §12.6).
 */
class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $achievements = Achievement::query()
            ->published()
            ->with('category', 'evidence')
            ->when($request->filled('level'), fn ($query) => $query->where('level', $request->string('level')))
            ->when($request->filled('year'), fn ($query) => $query->where('year', $request->integer('year')))
            ->latest('year')
            ->paginate(15)
            ->withQueryString();

        return view('public.achievements.index', [
            'achievements' => $achievements,
            'levels' => AchievementLevel::cases(),
            'years' => Achievement::query()
                ->published()
                ->whereNotNull('year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year'),
            'selectedLevel' => $request->string('level')->value(),
            'selectedYear' => $request->integer('year') ?: null,
        ]);
    }

    public function show(Achievement $achievement): View
    {
        abort_unless($achievement->status === ContentStatus::Published, 404);

        return view('public.achievements.show', [
            'achievement' => $achievement->load('category', 'evidence', 'relatedActivity', 'relatedProgram'),
        ]);
    }
}
