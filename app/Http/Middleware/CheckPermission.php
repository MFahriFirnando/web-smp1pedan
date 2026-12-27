<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-side permission gate (PRD §4.3): front-end visibility is never
 * a security boundary, so every protected route re-checks permissions on
 * the server. Usage: ->middleware('permission:content.create').
 *
 * When several permissions are listed, the user needs any one of them.
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user('admin');

        abort_unless($user !== null, 403);

        // Any one of the listed permissions grants access.
        $allowed = collect($permissions)->contains(
            fn (string $permission) => $user->hasPermission($permission)
        );

        abort_if(
            ! $allowed,
            403,
            'Anda tidak memiliki izin untuk mengakses bagian ini.'
        );

        return $next($request);
    }
}
