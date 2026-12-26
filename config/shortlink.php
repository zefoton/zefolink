<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Base URL / Domain
    |--------------------------------------------------------------------------
    |
    | Fallback domain when base_url is not configured in the admin panel.
    | In production, base_url is configured directly from /admin/settings.
    |
    */
    'base_url' => rtrim(env('APP_URL', 'http://127.0.0.1:9090'), '/'),

    /*
    |--------------------------------------------------------------------------
    | App version
    |--------------------------------------------------------------------------
    |
    | Current release version, shown in the public footer and used as the
    | canonical reference for the changelog page (/changelog).
    |
    */
    'version' => env('SHORTLINK_VERSION', '2.0.0'),

    /*
    |--------------------------------------------------------------------------
    | Open-Source GitHub Repository
    |--------------------------------------------------------------------------
    |
    | Fallback URL when github_url is not configured in /admin/settings.
    |
    */
    'github_url' => env('GITHUB_REPO_URL', 'https://github.com/zefoton/zefolink'),

    /*
    |--------------------------------------------------------------------------
    | Donation
    |--------------------------------------------------------------------------
    |
    | Link used by the "Donasi" buttons across the public navbar, footer,
    | dashboard sidebar and the splash page. Points at the Zefoton Technologies
    | support page.
    |
    */
    'donate_url' => env('SHORTLINK_DONATE_URL', 'https://zefoton.com/donate-id'),

    /*
    |--------------------------------------------------------------------------
    | Anonymous links time-to-live (days)
    |--------------------------------------------------------------------------
    |
    | Links created by visitors who are not logged in automatically expire
    | after this many days. This is intentionally hardcoded to 90 days (3
    | months) and NOT configurable at runtime — it cannot be changed from the
    | admin panel. Logged-in users control expiry themselves.
    |
    */
    'anonymous_ttl_days' => 90,

    /*
    |--------------------------------------------------------------------------
    | Admin bootstrap credentials (AdminSeeder)
    |--------------------------------------------------------------------------
    |
    | While either ADMIN_EMAIL or ADMIN_PASSWORD is empty, /login and /register
    | answer with an "admin not configured" notice (HTTP 503) — see
    | App\Http\Middleware\EnsureAdminConfigured. Everything else (landing page,
    | anonymous shortener, short links, biolink pages) keeps working normally.
    |
    | Set BOTH ADMIN_EMAIL and ADMIN_PASSWORD in .env, then run
    | `php artisan config:clear` (or ./start.sh) to pick them up.
    |
    */
    'admin_name' => env('ADMIN_NAME', 'Admin'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

];
