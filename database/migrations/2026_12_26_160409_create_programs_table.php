<?php

use App\Enums\ContentStatus;
use App\Enums\ProgramPhase;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * School programs (PRD §6.5, §10.1). The editorial workflow `status`
     * is separate from the delivery `phase` so an active program is never
     * confused with a historical one.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('summary', 500)->nullable();
            $table->longText('description')->nullable();
            $table->text('objective')->nullable();
            $table->string('audience')->nullable();
            $table->string('schedule')->nullable();
            $table->text('outcomes')->nullable();
            $table->enum('phase', ProgramPhase::values())->default(ProgramPhase::Planned->value);
            $table->enum('status', ContentStatus::values())->default(ContentStatus::Draft->value);
            $table->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('phase');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
