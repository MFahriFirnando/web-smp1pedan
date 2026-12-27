<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Editorial workflow (PRD §9.1): Draft → In Review → Approved →
 * Scheduled → Published → Archived, with Needs Changes as the reviewer
 * return path. Invalid transitions are rejected with 422.
 */
class ContentWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function editor(): User
    {
        $user = User::factory()->create();

        $user->roles()->attach(Role::query()->where('slug', 'editor')->firstOrFail());

        return $user;
    }

    public function test_draft_to_published_walks_the_full_workflow(): void
    {
        $post = Post::factory()->create();

        $this->assertSame(ContentStatus::Draft, $post->status);

        $post->submitForReview();
        $this->assertSame(ContentStatus::InReview, $post->fresh()->status);

        $post->approve();
        $this->assertSame(ContentStatus::Approved, $post->fresh()->status);

        $post->publish();

        $published = $post->fresh();
        $this->assertSame(ContentStatus::Published, $published->status);
        $this->assertNotNull($published->published_at);
    }

    public function test_invalid_transition_is_rejected_with_422(): void
    {
        $post = Post::factory()->create(); // Draft

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('Transisi');

        // Draft → Published skips the required review steps.
        $post->publish();
    }

    public function test_needs_changes_path_returns_content_to_review(): void
    {
        $post = Post::factory()->create();

        $post->submitForReview();
        $post->requestChanges();

        $this->assertSame(ContentStatus::NeedsChanges, $post->fresh()->status);

        $post->submitForReview();

        $this->assertSame(ContentStatus::InReview, $post->fresh()->status);
    }

    public function test_scheduling_then_publishing(): void
    {
        $post = Post::factory()->create();

        $post->submitForReview();
        $post->approve();

        $when = now()->addDays(2);
        $post->scheduleFor($when);

        $scheduled = $post->fresh();
        $this->assertSame(ContentStatus::Scheduled, $scheduled->status);
        $this->assertEqualsWithDelta($when->getTimestamp(), $scheduled->scheduled_for->getTimestamp(), 2);

        $post->publish();

        $this->assertSame(ContentStatus::Published, $post->fresh()->status);
    }

    public function test_published_content_can_be_unpublished_then_archived(): void
    {
        $post = Post::factory()->published()->create();

        $post->unpublish();
        $this->assertSame(ContentStatus::Unpublished, $post->fresh()->status);

        $post->archive();
        $this->assertSame(ContentStatus::Archived, $post->fresh()->status);
    }

    public function test_updating_published_content_records_a_revision(): void
    {
        $post = Post::factory()->published()->create();

        $post->update(['title' => 'Judul yang Diperbarui']);

        $this->assertDatabaseHas('revisions', [
            'content_type' => 'Post',
            'content_id' => $post->getKey(),
        ]);
    }

    public function test_editor_can_advance_content_through_the_admin_workflow(): void
    {
        $this->actingAs($this->editor(), 'admin');

        $post = Post::factory()->create();

        $this->post('http://admin.localhost/content/news/'.$post->id.'/submit');
        $this->assertSame(ContentStatus::InReview, $post->fresh()->status);

        $this->post('http://admin.localhost/content/news/'.$post->id.'/approve');
        $this->assertSame(ContentStatus::Approved, $post->fresh()->status);

        $this->post('http://admin.localhost/content/news/'.$post->id.'/publish');
        $this->assertSame(ContentStatus::Published, $post->fresh()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'content.published',
            'subject_type' => 'Post',
            'subject_id' => $post->getKey(),
        ]);
    }

    public function test_workflow_rejects_an_invalid_transition_via_http(): void
    {
        $this->actingAs($this->editor(), 'admin');

        $post = Post::factory()->create(); // Draft

        $this->post('http://admin.localhost/content/news/'.$post->id.'/publish')
            ->assertStatus(422);
    }

    public function test_workflow_actions_require_permission(): void
    {
        $auditor = User::factory()->create();
        $auditor->roles()->attach(Role::query()->where('slug', 'auditor')->firstOrFail());

        $this->actingAs($auditor, 'admin');

        $post = Post::factory()->create();

        $this->post('http://admin.localhost/content/news/'.$post->id.'/submit')
            ->assertForbidden();
    }
}
