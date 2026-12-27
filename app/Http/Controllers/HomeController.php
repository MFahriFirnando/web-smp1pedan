<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public homepage (PRD §6.2, PUB-001): an editorial landing page in
 * Indonesian, showing the school identity, latest published activities,
 * featured programs, current announcements, featured achievements, and
 * the newest news — all server-rendered, no front-end framework.
 */
class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $school = SchoolProfile::current();

        // Homepage composition (PRD §8.4): the 'beranda' page and its
        // ordered sections drive the landing layout.
        $homepage = Page::query()
            ->where('slug', 'beranda')
            ->published()
            ->with('sections')
            ->first();

        $activities = Activity::query()
            ->published()
            ->with('cover')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $announcements = Announcement::query()
            ->current()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $achievements = Achievement::query()
            ->published()
            ->where('is_featured', true)
            ->latest('year')
            ->limit(4)
            ->get();

        $posts = Post::query()
            ->published()
            ->with('cover', 'category')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $navigation = MenuItem::query()
            ->visible()
            ->topLevel()
            ->orderBy('position')
            ->with('children')
            ->get();

        return view('public.home', [
            'school' => $school,
            'homepage' => $homepage,
            'activities' => $activities,
            'announcements' => $announcements,
            'achievements' => $achievements,
            'posts' => $posts,
            'navigation' => $navigation,
        ]);
    }
}
