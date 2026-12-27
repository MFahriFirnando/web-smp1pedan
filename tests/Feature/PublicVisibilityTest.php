<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Post;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Public visibility (PRD §9.1, PUB-008): only published content is
 * visible to visitors; drafts, scheduled, and archived items stay in
 * the CMS until published.
 */
class PublicVisibilityTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_only_published_posts_appear_in_the_public_news_listing(): void
    {
        Post::factory()->published()->create(['title' => 'Judul Tayang', 'slug' => 'judul-tayang']);
        Post::factory()->create(['title' => 'Judul Draf', 'slug' => 'judul-draf']);
        Post::factory()->create([
            'title' => 'Judul Arsip',
            'slug' => 'judul-arsip',
            'status' => ContentStatus::Archived,
        ]);

        $this->get('http://localhost/berita')
            ->assertOk()
            ->assertSee('Judul Tayang')
            ->assertDontSee('Judul Draf')
            ->assertDontSee('Judul Arsip');
    }

    public function test_unpublished_posts_return_404_on_the_public_site(): void
    {
        $draft = Post::factory()->create(['slug' => 'berita-draf']);
        $published = Post::factory()->published()->create(['slug' => 'berita-tayang']);

        $this->get('http://localhost/berita/'.$draft->slug)->assertNotFound();
        $this->get('http://localhost/berita/'.$published->slug)->assertOk();
    }

    public function test_only_published_activities_appear_in_the_public_listing(): void
    {
        Activity::factory()->published()->create(['title' => 'Kegiatan Terbit', 'slug' => 'kegiatan-terbit']);
        Activity::factory()->create(['title' => 'Kegiatan Draf', 'slug' => 'kegiatan-draf']);

        $this->get('http://localhost/kegiatan')
            ->assertOk()
            ->assertSee('Kegiatan Terbit')
            ->assertDontSee('Kegiatan Draf');
    }

    public function test_draft_announcement_detail_returns_404(): void
    {
        $announcement = Announcement::factory()->create(['slug' => 'pengumuman-draf']);

        $this->get('http://localhost/pengumuman/'.$announcement->slug)->assertNotFound();
    }

    public function test_published_scope_returns_only_published_content(): void
    {
        Post::factory()->published()->create();
        Post::factory()->create();
        Post::factory()->create(['status' => ContentStatus::Archived]);

        $this->assertSame(1, Post::query()->published()->count());
    }
}
