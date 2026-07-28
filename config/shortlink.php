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
    'base_url' => rtrim(env('SHORTLINK_BASE_URL', env('APP_URL', 'http://localhost')), '/'),

    /*
    |--------------------------------------------------------------------------
    | Anonymous links time-to-live (days)
    |--------------------------------------------------------------------------
    |
    | Links created by visitors who are not logged in automatically expire
    | after this many days. Logged-in users control expiry themselves.
    |
    */
    'anonymous_ttl_days' => (int) env('SHORTLINK_ANON_TTL_DAYS', 90),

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

];
