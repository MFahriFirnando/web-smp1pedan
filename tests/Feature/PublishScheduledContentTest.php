<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Activity;
use App\Models\Post;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Scheduled publishing (PRD §9.2, §13.4): the content:publish-scheduled
 * command publishes approved content whose scheduled time has arrived,
 * using the configured Asia/Jakarta timezone.
 */
class PublishScheduledContentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_scheduled_content_past_due_is_published(): void
    {
        $post = Post::factory()->create([
            'status' => ContentStatus::Scheduled,
            'scheduled_for' => now()->subHour(),
        ]);

        Activity::factory()->create([
            'status' => ContentStatus::Scheduled,
            'scheduled_for' => now()->subDay(),
        ]);

        $this->artisan('content:publish-scheduled')->assertExitCode(0);

        $published = $post->fresh();
        $this->assertSame(ContentStatus::Published, $published->status);
        $this->assertNotNull($published->published_at);

        $this->assertSame(ContentStatus::Published, Activity::query()->firstOrFail()->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'content.scheduled_published',
        ]);
    }

    public function test_future_scheduled_content_is_left_alone(): void
    {
        $post = Post::factory()->create([
            'status' => ContentStatus::Scheduled,
            'scheduled_for' => now()->addDay(),
        ]);

        $this->artisan('content:publish-scheduled')->assertExitCode(0);

        $this->assertSame(ContentStatus::Scheduled, $post->fresh()->status);
        $this->assertNull($post->fresh()->published_at);
    }

    public function test_unscheduled_drafts_are_not_published(): void
    {
        Post::factory()->create(); // Draft, no schedule

        $this->artisan('content:publish-scheduled')->assertExitCode(0);

        $this->assertSame(ContentStatus::Draft, Post::query()->firstOrFail()->status);
    }

    public function test_command_reports_published_and_failed_counts(): void
    {
        Post::factory()->create([
            'status' => ContentStatus::Scheduled,
            'scheduled_for' => now()->subMinute(),
        ]);

        Post::factory()->create([
            'status' => ContentStatus::Scheduled,
            'scheduled_for' => now()->addWeek(),
        ]);

        $this->artisan('content:publish-scheduled')
            ->expectsOutputToContain('1 konten diterbitkan, 0 gagal')
            ->assertExitCode(0);
    }
}
