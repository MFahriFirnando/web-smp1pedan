<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public search (PRD §10.3): a simple LIKE-based search across published
 * content types. Full-text indexes are deliberately avoided for portability
 * across sqlite (dev) and MySQL/PostgreSQL (production, PRD §13.2).
 */
class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        $results = [
            'activities' => collect(),
            'posts' => collect(),
            'announcements' => collect(),
            'achievements' => collect(),
            'programs' => collect(),
            'galleries' => collect(),
        ];

        if ($term !== '') {
            $like = '%'.mb_strtolower($term).'%';

            $results['activities'] = Activity::query()
                ->published()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(summary) LIKE ?', [$like]))
                ->limit(5)->get();

            $results['posts'] = Post::query()
                ->published()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(summary) LIKE ?', [$like]))
                ->limit(5)->get();

            $results['announcements'] = Announcement::query()
                ->current()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(body) LIKE ?', [$like]))
                ->limit(5)->get();

            $results['achievements'] = Achievement::query()
                ->published()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$like]))
                ->limit(5)->get();

            $results['programs'] = Program::query()
                ->published()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(summary) LIKE ?', [$like]))
                ->limit(5)->get();

            $results['galleries'] = Gallery::query()
                ->published()
                ->where(fn ($q) => $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$like]))
                ->limit(5)->get();
        }

        return view('public.search.index', [
            'term' => $term,
            'results' => $results,
        ]);
    }
}
