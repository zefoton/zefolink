<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cloudflare Turnstile
    |--------------------------------------------------------------------------
    |
    | Turnstile protects public forms (login, register, anonymous shortlink,
    | abuse report) from bots. Configure it entirely through the environment:
    |
    |   TURNSTILE_ENABLED=true
    |   TURNSTILE_SITE_KEY=<public site key>
    |   TURNSTILE_SECRET=<secret>
    |
    | Set TURNSTILE_ENABLED=false while developing locally. When enabled the
    | integration FAILS CLOSED: missing/invalid tokens are rejected and, if
    | the secret is missing, siteverify rejects every attempt. This is on
    | purpose — never ship with an empty secret.
    |
    */

    'enabled' => env('TURNSTILE_ENABLED', false),

    'site_key' => env('TURNSTILE_SITE_KEY', ''),

    'secret' => env('TURNSTILE_SECRET', ''),

];
