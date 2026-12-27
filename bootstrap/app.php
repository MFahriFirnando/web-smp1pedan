<?php

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\SetSecurityHeaders;
use App\Http\Middleware\SetSiteContext;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind a reverse proxy (Nginx/Apache with PHP-FPM, PRD §13.2),
        // trust forwarded headers so HTTPS detection and client IPs are correct.
        $middleware->trustProxies(at: '*');

        // Host-aware site context and baseline security headers on every
        // web route (PRD §12.2, §12.4). Prepended so the session cookie
        // name is resolved before the session starts.
        $middleware->web(prepend: [
            SetSiteContext::class,
            SetSecurityHeaders::class,
        ]);

        $middleware->alias([
            'permission' => CheckPermission::class,
        ]);

        // Host-aware auth redirects (PRD §12.1, §13.3): unauthenticated
        // admin visitors are sent to the admin sign-in screen instead of
        // a bare 401, and signed-in admins skip the sign-in screens.
        $isAdminHost = fn (Request $request): bool => in_array(
            mb_strtolower($request->getHost()),
            (array) config('sites.admin.hosts'),
            true
        );

        $middleware->redirectGuestsTo(
            fn (Request $request) => $isAdminHost($request) ? route('admin.login') : null
        );

        $middleware->redirectUsersTo(
            fn (Request $request) => $isAdminHost($request) ? route('admin.dashboard') : null
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
