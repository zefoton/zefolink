<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Resolves DNS records and probes whether a custom domain actually reaches
 * the BeznLink origin.
 *
 * The live DNS verification in `Domain::dnsStatus()` goes through this class
 * so tests can bind a fake instance (or use `Http::fake()`) instead of hitting
 * the real network.
 */
class DnsResolver
{
    /**
     * Wrap dns_get_record so a resolver failure (false) becomes an empty array.
     *
     * @return array<int, array<string, mixed>>
     */
    public function records(string $host, int $type): array
    {
        return @dns_get_record($host, $type) ?: [];
    }

    /**
     * Whether the host currently reaches the BeznLink app.
     *
     * A custom domain that is set up correctly always ends up on our server:
     *
     * - a still-unverified domain gets redirected by the `resolve-custom-domain`
     *   middleware (302 → base URL), which proves the traffic already reaches us;
     * - a working domain answers 200 with our built assets marker.
     *
     * The result is cached briefly so re-rendering the dashboard status card
     * does not fire an HTTP request on every page load.
     */
    public function reachesOrigin(string $host): bool
    {
        return (bool) Cache::remember('domain-reach:'.md5($host), 60, function () use ($host) {
            foreach (['https', 'http'] as $scheme) {
                if ($this->probe("{$scheme}://{$host}/")) {
                    return true;
                }
            }

            return false;
        });
    }

    protected function probe(string $url): bool
    {
        try {
            $response = Http::withOptions([
                'allow_redirects' => false,
                'verify' => false,
                'timeout' => 8,
                'connect_timeout' => 4,
            ])->get($url);
        } catch (\Throwable) {
            return false;
        }

        if ($response->status() === 302 || $response->status() === 301) {
            $location = strtolower((string) $response->header('Location'));
            $base = strtolower(SiteSettings::baseHost());

            return $location !== '' && str_contains($location, $base);
        }

        if ($response->status() === 200) {
            return str_contains((string) $response->body(), 'build/assets/');
        }

        return false;
    }
}
