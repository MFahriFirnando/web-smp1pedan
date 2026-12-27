<?php

namespace App\Console\Commands;

use App\Enums\ContentStatus;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\Program;
use App\Services\AuditLogger;
use Illuminate\Console\Command;

/**
 * Scheduled publishing (PRD §9.2, §13.4): content approved with a future
 * publication time is published by the scheduler using the configured
 * Asia/Jakarta timezone. If a scheduled item fails to publish, the error
 * is logged and surfaced to an administrator.
 */
class PublishScheduledContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'content:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publikasikan konten yang waktu tayang terjadwalnya telah tiba';

    /**
     * Execute the console command.
     */
    public function handle(AuditLogger $auditLogger): int
    {
        $models = [
            Activity::class,
            Post::class,
            Announcement::class,
            Achievement::class,
            Program::class,
            Page::class,
            Gallery::class,
        ];

        $published = 0;
        $failed = 0;

        foreach ($models as $model) {
            $due = $model::query()
                ->where('status', ContentStatus::Scheduled->value)
                ->whereNotNull('scheduled_for')
                ->where('scheduled_for', '<=', now())
                ->get();

            foreach ($due as $item) {
                try {
                    $item->publish();
                    $published++;

                    $auditLogger->log('content.scheduled_published', $item, [
                        'via' => 'scheduler',
                    ]);
                } catch (\Throwable $e) {
                    $failed++;

                    // Log the error and alert an administrator (PRD §9.2).
                    $auditLogger->log('content.schedule_failed', $item, [
                        'error' => $e->getMessage(),
                    ]);

                    $this->components->error(
                        sprintf('Gagal menerbitkan %s #%d: %s', class_basename($model), $item->getKey(), $e->getMessage())
                    );
                }
            }
        }

        $this->components->info(sprintf(
            'Penjadwalan publikasi: %d konten diterbitkan, %d gagal.',
            $published,
            $failed,
        ));

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
