<?php

namespace App\Listeners;

use App\Services\AuditLogger;
use Illuminate\Auth\Events\Failed;

/**
 * Records failed sign-in attempts in the audit trail (PRD §12.3).
 * Never stores passwords or reset tokens (PRD §12.3).
 */
class LogFailedLogin
{
    public function __construct(private AuditLogger $auditLogger) {}

    public function handle(Failed $event): void
    {
        $this->auditLogger->log('auth.login.failed', null, [
            'guard' => $event->guard ?? 'admin',
            'email' => is_string($event->credentials['email'] ?? null)
                ? $event->credentials['email']
                : null,
        ]);
    }
}
