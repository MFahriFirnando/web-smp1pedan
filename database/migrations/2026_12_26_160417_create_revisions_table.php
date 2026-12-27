<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Content change history (PRD §9.3, §10.1): who changed what and
     * when, so published content can be inspected and restored.
     */
    public function up(): void
    {
        Schema::create('revisions', function (Blueprint $table) {
            $table->id();
            $table->string('content_type');
            $table->unsignedBigInteger('content_id');
            $table->unsignedInteger('version')->default(1);
            $table->json('payload');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['content_type', 'content_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisions');
    }
};
