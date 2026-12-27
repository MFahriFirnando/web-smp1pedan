<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Login;

/**
 * Records successful admin sign-ins in the audit trail (PRD §12.3).
 */
class LogLogin
{
    public function __construct(private AuditLogger $auditLogger) {}

    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $this->auditLogger->log('auth.login', $user, [
            'guard' => $event->guard ?? 'admin',
        ]);
    }
}
