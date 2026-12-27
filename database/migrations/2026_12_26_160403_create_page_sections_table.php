<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reusable page modules with typed JSON payloads (PRD §10.2):
     * prefer validated section schemas over arbitrary HTML blobs.
     */
    public function up(): void
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
            $table->string('section_type');
            $table->json('content_json');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('enabled')->default(true);
            $table->timestamps();

            $table->index(['page_id', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_sections');
    }
};
