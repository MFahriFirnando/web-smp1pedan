<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Shared taxonomy for activities, news, announcements, achievements,
     * programs, galleries, and tags (PRD §10.1). Categories are managed
     * by admins, not hard-coded (PRD §7.1).
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('content_type');
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['slug', 'content_type']);
            $table->index('content_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
