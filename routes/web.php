<?php

/*
|--------------------------------------------------------------------------
| Web Routes — Host-Separated Public Website and Admin CMS (PRD §13.3)
|--------------------------------------------------------------------------
|
| One Laravel application, one content database, two host-separated
| experiences:
|
|   - Public website → main domain     → routes/public.php
|   - Admin CMS      → admin subdomain → routes/admin.php
|
| Admin routes are registered only for explicitly configured admin
| hostnames, so administrative surfaces never appear on the public host.
|
*/

use Illuminate\Support\Facades\Route;

foreach (config('sites.public.hosts') as $host) {
    Route::domain($host)->group(base_path('routes/public.php'));
}

foreach (config('sites.admin.hosts') as $host) {
    Route::domain($host)->group(base_path('routes/admin.php'));
}
