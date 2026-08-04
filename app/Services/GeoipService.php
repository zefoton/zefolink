<?php

namespace App\Services;

/**
 * Lightweight geolocation lookup.
 *
 * By default returns nulls (privacy-first, no external calls). If a MaxMind
 * database or an external API is configured later, this is the single place
 * to wire it in. For local/demo data we map common private ranges to "Local".
 */
class GeoipService
{
    /**
     * @return array{country_code: ?string, country_name: ?string, city: ?string}
     */
    public function lookup(?string $ip): array
    {
        $empty = ['country_code' => null, 'country_name' => null, 'city' => null];

        if (! $ip) {
            return $empty;
        }

        // Localhost / private ranges — useful for local development display.
        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return ['country_code' => 'ID', 'country_name' => 'Indonesia', 'city' => 'Localhost'];
        }

        return $empty;
    }
}
