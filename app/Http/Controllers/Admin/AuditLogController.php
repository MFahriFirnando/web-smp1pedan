<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Audit trail viewer (PRD §12.3): security and administrative logs,
 * append-only with no delete route. Secrets (passwords, reset tokens,
 * MFA secrets) are never stored here.
 */
class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = AuditLog::query()
            ->with('actor')
            ->when($request->filled('action'), fn ($query) => $query->where('action', $request->string('action')))
            ->when($request->filled('actor'), fn ($query) => $query->where('actor_id', $request->integer('actor')))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return view('admin.audit_logs.index', [
            'logs' => $logs,
            'actions' => AuditLog::query()->distinct()->orderBy('action')->pluck('action'),
            'selectedAction' => $request->string('action')->value(),
        ]);
    }
}
