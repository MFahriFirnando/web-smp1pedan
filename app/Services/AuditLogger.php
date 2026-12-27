<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Single audit trail for security-relevant administrative changes
 * (PRD §12.3): logins, content create/edit/publish/unpublish/delete,
 * media upload/delete, settings changes, and user/role changes.
 *
 * Logs must avoid storing passwords, reset tokens, MFA secrets, full
 * sensitive form payloads, or unnecessary student personal data.
 */
class AuditLogger
{
    /**
     * Append one audit entry. The actor defaults to the authenticated
     * admin user; failed-authentication entries may have no actor.
     */
    public function log(
        string $action,
        Model|string|null $subject = null,
        array $metadata = [],
        ?User $actor = null,
    ): AuditLog {
        $actor ??= auth('admin')->user() ?? auth()->user();

        return AuditLog::create([
            'actor_id' => $actor?->getKey(),
            'action' => $action,
            'subject_type' => $this->subjectType($subject),
            'subject_id' => $this->subjectId($subject),
            'ip_address' => request()->ip(),
            'user_agent' => mb_substr((string) request()->userAgent(), 0, 500) ?: null,
            'metadata' => $metadata !== [] ? $metadata : null,
        ]);
    }

    private function subjectType(Model|string|null $subject): ?string
    {
        return match (true) {
            $subject instanceof Model => class_basename($subject),
            is_string($subject) && $subject !== '' => $subject,
            default => null,
        };
    }

    private function subjectId(Model|string|null $subject): ?int
    {
        return $subject instanceof Model ? (int) $subject->getKey() : null;
    }
}
