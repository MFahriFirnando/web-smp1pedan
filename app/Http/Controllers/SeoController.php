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
use Illuminate\Http\Response;

/**
 * SEO endpoints (PRD §13.3, §15.1): XML sitemap of published content and
 * robots policy. Only published content is listed; unpublished content
 * never appears in public sitemaps.
 */
class SeoController extends Controller
{
    public function sitemap(Request $request): Response
    {
        $urls = [];

        $sources = [
            'home' => [],
            'profile.index' => [],
            'profile.keunggulan' => [],
            'programs.index' => [],
            'achievements.index' => [],
            'activities.index' => [],
            'posts.index' => [],
            'announcements.index' => [],
            'galleries.index' => [],
            'spmb.show' => [],
            'contact.show' => [],
            'search.index' => [],
            'pages.privacy' => [],
        ];

        foreach ($sources as $name => $_) {
            $urls[] = ['loc' => route($name), 'priority' => '0.7'];
        }

        $models = [
            'activities.show' => Activity::class,
            'posts.show' => Post::class,
            'announcements.show' => Announcement::class,
            'achievements.show' => Achievement::class,
            'programs.show' => Program::class,
            'galleries.show' => Gallery::class,
        ];

        foreach ($models as $routeName => $model) {
            /** @var Model $item */
            foreach ($model::query()->published()->get() as $item) {
                $urls[] = [
                    'loc' => route($routeName, $item),
                    'lastmod' => optional($item->published_at)->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        }

        /** @var Page $page */
        // Structural pages live on dedicated named routes (PRD §5.1);
        // only mapped slugs appear in the sitemap so no URL 404s.
        $pageRoutes = [
            'beranda' => 'home',
            'sejarah' => 'profile.sejarah',
            'visi-misi' => 'profile.visi-misi',
            'identitas' => 'profile.identitas',
            'struktur' => 'profile.struktur',
            'guru-staf' => 'profile.guru-staf',
            'fasilitas' => 'profile.fasilitas',
            'spmb' => 'spmb.show',
            'kebijakan-privasi' => 'pages.privacy',
        ];

        foreach (Page::query()->published()->get() as $page) {
            if (isset($pageRoutes[$page->slug])) {
                $urls[] = [
                    'loc' => route($pageRoutes[$page->slug]),
                    'lastmod' => optional($page->published_at)->toAtomString(),
                    'priority' => '0.5',
                ];
            }
        }

        $xml = view('public.seo.sitemap', ['urls' => $urls])->render();

        // Prepend the XML declaration here: short_open_tag is On, so a bare
        // "<?xml" inside the Blade view would be tokenized as a short open tag.
        return response('<?xml version="1.0" encoding="UTF-8"?>'.$xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function robots(Request $request): Response
    {
        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /preview/',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($body, 200)->header('Content-Type', 'text/plain');
    }
}
