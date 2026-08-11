<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Base URL / Domain
    |--------------------------------------------------------------------------
    |
    | The default domain used to build short links, e.g. "https://bezn.me" or,
    | in a local setup, "http://localhost:8000". Falls back to APP_URL
    | when SHORTLINK_BASE_URL is not set. Users with a verified custom
    | domain can attach it to override this value per-link.
    |
    */
    'base_url' => rtrim(env('SHORTLINK_BASE_URL') ?: env('APP_URL', 'http://localhost'), '/'),

    /*
    |--------------------------------------------------------------------------
    | App version
    |--------------------------------------------------------------------------
    |
    | Current release version, shown in the public footer and used as the
    | canonical reference for the changelog page (/changelog).
    |
    */
    'version' => env('SHORTLINK_VERSION', '1.1.0'),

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
    | Custom-domain CNAME target
    |--------------------------------------------------------------------------
    |
    | Bare hostname (no scheme) user custom domains must CNAME to. Defaults to
    | the host of the effective base URL (e.g. "bezn.me").
    |
    | When the main domain is fronted by a CDN such as Cloudflare, a proxied
    | CNAME to it is blocked (Cloudflare Error 1014 "CNAME Cross-User Banned")
    | because the target belongs to another Cloudflare account — and even a
    | DNS-only CNAME would resolve to the CDN edge, not to this origin server.
    | In that setup set SHORTLINK_CNAME_TARGET to a DNS-only alias host that
    | resolves straight to the origin IP (e.g. "origin.bezn.me"), so custom
    | domains reach the app instead of the CDN. Empty = default base-URL host.
    |
    */
    'cname_target' => trim((string) env('SHORTLINK_CNAME_TARGET')),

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
