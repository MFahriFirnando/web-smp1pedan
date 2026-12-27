<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * CMS fields for admin accounts (PRD §4.4, §10.1, §12.1): account
     * status, last login, and MFA support. No public self-registration —
     * accounts are provisioned by a Super Administrator.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['active', 'disabled'])->default('active')->after('email');
            $table->timestamp('last_login_at')->nullable()->after('status');
            $table->boolean('mfa_enabled')->default(false)->after('last_login_at');
            $table->text('mfa_secret')->nullable()->after('mfa_enabled');
            $table->json('mfa_recovery_codes')->nullable()->after('mfa_secret');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'last_login_at',
                'mfa_enabled',
                'mfa_secret',
                'mfa_recovery_codes',
            ]);
        });
    }
};
