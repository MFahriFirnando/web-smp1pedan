<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * SEO endpoints (PRD §13.3, §15.1): an XML sitemap of published content
 * only, and a robots policy that keeps preview links out of indexes.
 */
class SeoTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_sitemap_lists_only_published_content(): void
    {
        Post::factory()->published()->create(['title' => 'Berita Tayang', 'slug' => 'berita-tayang']);
        Post::factory()->create(['title' => 'Berita Draf', 'slug' => 'berita-draf']);

        Activity::factory()->published()->create(['title' => 'Kegiatan Tayang', 'slug' => 'kegiatan-tayang']);

        $response = $this->get('http://localhost/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');

        $xml = $response->content();

        $this->assertStringContainsString('/berita/berita-tayang', $xml);
        $this->assertStringContainsString('/kegiatan/kegiatan-tayang', $xml);
        $this->assertStringNotContainsString('berita-draf', $xml);

        // Static public pages are always present.
        $this->assertStringContainsString('/profil', $xml);
        $this->assertStringContainsString('/spmb', $xml);
    }

    public function test_sitemap_maps_structural_pages_to_their_named_routes(): void
    {
        Page::factory()->published()->create(['slug' => 'sejarah']);
        Page::factory()->published()->create(['slug' => 'halaman-tanpa-peta']);

        $xml = $this->get('http://localhost/sitemap.xml')->content();

        $this->assertStringContainsString('/profil/sejarah', $xml);
        $this->assertStringNotContainsString('halaman-tanpa-peta', $xml);
    }

    public function test_robots_policy_allows_content_and_blocks_previews(): void
    {
        $response = $this->get('http://localhost/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');

        $this->assertStringContainsString('User-agent: *', $response->content());
        $this->assertStringContainsString('Allow: /', $response->content());
        $this->assertStringContainsString('Disallow: /preview/', $response->content());
        $this->assertStringContainsString('Sitemap: ', $response->content());
    }
}
