<?php

/*
|--------------------------------------------------------------------------
| Console Routes — Scheduler (PRD §9.2, §13.4)
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\Schedule;

/*
 * Scheduled publishing: content approved with a future publication time
 * is published automatically using the configured Asia/Jakarta timezone.
 * Failures are logged and surfaced to administrators (PRD §9.2).
 */
Schedule::command('content:publish-scheduled')->everyMinute();
