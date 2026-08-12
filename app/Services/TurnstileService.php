<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    /**
     * Whether Turnstile is active for the current request.
     */
    public function enabled(): bool
    {
        return (bool) config('turnstile.enabled');
    }

    /**
     * Site key used by the frontend widget.
     */
    public function siteKey(): string
    {
        return (string) config('turnstile.site_key');
    }

    /**
     * Verify a cf-turnstile-response token against Cloudflare's siteverify
     * endpoint. Always called from the server (never the browser).
     *
     * Fail-closed: when enabled, a missing token, a network error, a non-2xx
     * response, or success !== true all return false.
     */
    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        if (! $this->enabled()) {
            return true;
        }

        if (! $token) {
            Log::warning('Turnstile: token kosong.');

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('turnstile.secret'),
                    'response' => $token,
                    'remoteip' => $remoteIp,
                ]);

            if (! $response->ok()) {
                Log::warning('Turnstile siteverify HTTP error: '.$response->status());

                return false;
            }

            if (! $response->json('success')) {
                Log::warning('Turnstile siteverify rejected: '.json_encode($response->json('error-codes')));

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Turnstile siteverify exception: '.$e->getMessage());

            return false;
        }
    }
}
