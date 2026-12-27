<?php

use App\Enums\AchievementLevel;
use App\Enums\ContentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Structured achievement records (PRD §6.6, §10.1). Achievements are
     * structured records, not free-text news, so filters and credible
     * proof of school performance are possible. Personal identifiers
     * should be minimal (PRD §12.6).
     */
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('recipient')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('event_name')->nullable();
            $table->string('organizer')->nullable();
            $table->enum('level', AchievementLevel::values())->default(AchievementLevel::School->value);
            $table->string('award_rank')->nullable();
            $table->date('achieved_on')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('evidence_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('related_activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->foreignId('related_program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('verification_status')->default('unverified');
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ContentStatus::values())->default(ContentStatus::Draft->value);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('level');
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
