<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Base URL / Domain
    |--------------------------------------------------------------------------
    |
    | The default domain used to build short links, e.g. "https://bezn.me" or,
    | in a self-hosted setup, "http://123.45.67.89:8000". Falls back to APP_URL
    | when SHORTLINK_BASE_URL is not set. Paying users can attach their own
    | verified domains which override this value per-link.
    |
    */
    'base_url' => rtrim(env('SHORTLINK_BASE_URL') ?: env('APP_URL', 'http://localhost'), '/'),

    /*
    |--------------------------------------------------------------------------
    | Donation
    |--------------------------------------------------------------------------
    |
    | Link used by the "Donasi" buttons across the public navbar, footer,
    | dashboard sidebar and the splash page. Points at the Bezn Project
    | donation page.
    |
    */
    'donate_url' => env('SHORTLINK_DONATE_URL', 'https://teer.id/beznproject'),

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
    | Custom domains
    |--------------------------------------------------------------------------
    |
    | Which plans are allowed to attach their own domains, and whether newly
    | added domains are auto-verified (handy for local/demo environments where
    | you cannot perform a real DNS TXT lookup).
    |
    */
    'custom_domain_plans' => ['business'],

    'auto_verify_domains' => (bool) env('SHORTLINK_AUTO_VERIFY_DOMAINS', false),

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
