<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin dashboard (PRD §8.2): counts by content type and status, recent
 * activity, upcoming scheduled items, and unread contact messages.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $contentTypes = [
            'Kegiatan' => Activity::class,
            'Berita' => Post::class,
            'Pengumuman' => Announcement::class,
            'Prestasi' => Achievement::class,
            'Program' => Program::class,
            'Halaman' => Page::class,
        ];

        $counts = [];

        foreach ($contentTypes as $label => $model) {
            $counts[$label] = [
                'total' => $model::query()->count(),
                'published' => $model::query()->where('status', ContentStatus::Published->value)->count(),
                'drafts' => $model::query()->where('status', ContentStatus::Draft->value)->count(),
                'in_review' => $model::query()->where('status', ContentStatus::InReview->value)->count(),
                'scheduled' => $model::query()->where('status', ContentStatus::Scheduled->value)->count(),
            ];
        }

        $recentContent = Activity::query()
            ->with('author')
            ->latest('updated_at')
            ->limit(8)
            ->get();

        $upcomingScheduled = collect()
            ->merge(
                Activity::query()
                    ->where('status', ContentStatus::Scheduled->value)
                    ->whereNotNull('scheduled_for')
                    ->where('scheduled_for', '>=', now())
                    ->orderBy('scheduled_for')
                    ->limit(5)
                    ->get()
            )
            ->merge(
                Post::query()
                    ->where('status', ContentStatus::Scheduled->value)
                    ->whereNotNull('scheduled_for')
                    ->where('scheduled_for', '>=', now())
                    ->orderBy('scheduled_for')
                    ->limit(5)
                    ->get()
            )
            ->merge(
                Announcement::query()
                    ->where('status', ContentStatus::Scheduled->value)
                    ->whereNotNull('scheduled_for')
                    ->where('scheduled_for', '>=', now())
                    ->orderBy('scheduled_for')
                    ->limit(5)
                    ->get()
            );

        return view('admin.dashboard', [
            'counts' => $counts,
            'recentContent' => $recentContent,
            'upcomingScheduled' => $upcomingScheduled,
            'newMessages' => ContactMessage::query()->where('status', 'new')->count(),
            'mediaCount' => Media::query()->count(),
        ]);
    }
}
