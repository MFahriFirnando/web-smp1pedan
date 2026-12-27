<?php

use App\Enums\AnnouncementPriority;
use App\Enums\ContentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Official time-bound announcements (PRD §6.8, §10.1). Expired
     * notices automatically leave current announcement areas and move
     * to the archive via effective_at / expires_at (PUB-008).
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('body');
            $table->enum('priority', AnnouncementPriority::values())->default(AnnouncementPriority::Normal->value);
            $table->string('audience')->nullable();
            $table->timestamp('effective_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('attachment_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->enum('status', ContentStatus::values())->default(ContentStatus::Draft->value);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
