<?php

namespace Database\Factories;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Audit trail factory (PRD §12.3): security and administrative audit
 * logs. Secrets (passwords, reset tokens, MFA secrets) must never be
 * stored here.
 *
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'actor_id' => null,
            'action' => fake()->randomElement([
                'auth.login',
                'auth.logout',
                'auth.login_failed',
                'content.created',
                'content.updated',
                'content.published',
                'media.uploaded',
                'settings.updated',
            ]),
            'subject_type' => null,
            'subject_id' => null,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'metadata' => null,
        ];
    }
}
