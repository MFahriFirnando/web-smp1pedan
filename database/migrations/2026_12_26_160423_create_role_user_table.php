<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Role assignments (PRD §4.4): access is assigned by role and, where
     * needed, by content scope or category.
     */
    public function up(): void
    {
        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('scope')->nullable();
            $table->timestamps();

            $table->unique(['role_id', 'user_id', 'scope']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_user');
    }
};
