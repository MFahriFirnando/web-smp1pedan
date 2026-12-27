<?php

/*
|--------------------------------------------------------------------------
| Site Hosts — Host-Separated Public Website and Admin CMS (PRD §13.3)
|--------------------------------------------------------------------------
|
| One Laravel application serves two host-separated experiences from a
| single content database:
|
|   - Public website  → main domain    (smpnegerisatupedan.sch.id)
|   - Admin CMS       → admin subdomain (admin.smpnegerisatupedan.sch.id)
|
| Each site lists every hostname that should resolve to it; the first
| entry is the canonical host. The proposed domains in the PRD are
| subject to availability and ownership confirmation (PRD §18.3).
|
*/

return [

    'public' => [
        'hosts' => array_values(array_filter(array_merge(
            [env('PUBLIC_SITE_HOST', 'smpnegerisatupedan.sch.id')],
            array_map('trim', explode(',', (string) env('PUBLIC_SITE_HOST_ALIASES', '')))
        ))),
    ],

    'admin' => [
        'hosts' => array_values(array_filter(array_merge(
            [env('ADMIN_SITE_HOST', 'admin.smpnegerisatupedan.sch.id')],
            array_map('trim', explode(',', (string) env('ADMIN_SITE_HOST_ALIASES', '')))
        ))),
    ],

];
