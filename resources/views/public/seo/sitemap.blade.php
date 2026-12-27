<?php // XML sitemap (PRD §13.3): only published content is listed. ?>
{{-- The XML declaration is prepended by SeoController::sitemap() so the view
     never contains a bare "<?" that the tokenizer could read as a short tag. --}}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($urls as $url)
        <url>
            <loc>{{ $url['loc'] }}</loc>
            @if (!empty($url['lastmod']))
                <lastmod>{{ $url['lastmod'] }}</lastmod>
            @endif
            <changefreq>weekly</changefreq>
            <priority>{{ $url['priority'] ?? '0.5' }}</priority>
        </url>
    @endforeach
</urlset>