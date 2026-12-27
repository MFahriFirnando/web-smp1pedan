<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Events\Logout;

/**
 * Records admin sign-outs in the audit trail (PRD §12.3).
 */
class LogLogout
{
    public function __construct(private AuditLogger $auditLogger) {}

    public function handle(Logout $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $this->auditLogger->log('auth.logout', $user, [
            'guard' => $event->guard ?? 'admin',
        ]);
    }
}
