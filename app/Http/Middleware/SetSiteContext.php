<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves which host-separated experience (PRD §13.3) is serving the
 * request and isolates the session cookie per surface (PRD §12.2).
 *
 * The public website and the admin CMS share one database but keep
 * separate sessions: the admin session cookie is host-only and is never
 * shared with the parent domain or the public hostname.
 */
class SetSiteContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = mb_strtolower($request->getHost());

        $publicHosts = (array) config('sites.public.hosts');
        $adminHosts = (array) config('sites.admin.hosts');

        $site = match (true) {
            in_array($host, $publicHosts, true) => 'public',
            in_array($host, $adminHosts, true) => 'admin',
            // Unknown hosts get the public experience; the admin CMS is
            // only reachable from explicitly configured admin hostnames.
            default => 'public',
        };

        config(['sites.current' => $site]);

        config([
            'session.cookie' => $site === 'admin'
                ? 'smpn1_admin_session'
                : 'smpn1_public_session',
        ]);

        // The session manager caches Store instances across requests handled
        // in the same process (test runs, long-running workers). Rename the
        // cached store's cookie so each surface keeps its own session cookie
        // (PRD §12.2). We deliberately keep the cached store rather than
        // rebuilding it: the "session.store" singleton is shared with the auth
        // guard and the redirector, so replacing it would strand flashed data
        // and session state (e.g. a parked MFA challenge) between requests.
        session()->driver()->setName(
            $site === 'admin' ? 'smpn1_admin_session' : 'smpn1_public_session'
        );

        View::share('site', $site);

        return $next($request);
    }
}
