<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * Lightweight, privacy-first geolocation.
 *
 * Country resolution comes from the CDN edge (Cloudflare's `CF-IPCountry`
 * header) rather than an IP database or an external API — no third-party
 * lookup, no request leaving the server, and nothing more precise than a
 * country is ever derived. City is never resolved.
 *
 * Without a CDN in front the header is absent and every field stays null, so
 * the app degrades to "no geo data" instead of guessing.
 */
class GeoipService
{
    /**
     * ISO 3166-1 alpha-2 → Indonesian country name, for the codes that show up
     * in practice. Unknown codes fall back to the raw code so the analytics
     * page still groups them correctly.
     */
    protected const COUNTRY_NAMES = [
        'ID' => 'Indonesia',
        'MY' => 'Malaysia',
        'SG' => 'Singapura',
        'TH' => 'Thailand',
        'VN' => 'Vietnam',
        'PH' => 'Filipina',
        'IN' => 'India',
        'JP' => 'Jepang',
        'KR' => 'Korea Selatan',
        'CN' => 'Tiongkok',
        'HK' => 'Hong Kong',
        'TW' => 'Taiwan',
        'AU' => 'Australia',
        'NZ' => 'Selandia Baru',
        'US' => 'Amerika Serikat',
        'CA' => 'Kanada',
        'BR' => 'Brasil',
        'GB' => 'Inggris',
        'IE' => 'Irlandia',
        'DE' => 'Jerman',
        'FR' => 'Prancis',
        'NL' => 'Belanda',
        'ES' => 'Spanyol',
        'IT' => 'Italia',
        'PT' => 'Portugal',
        'SE' => 'Swedia',
        'NO' => 'Norwegia',
        'FI' => 'Finlandia',
        'DK' => 'Denmark',
        'PL' => 'Polandia',
        'RU' => 'Rusia',
        'TR' => 'Turki',
        'SA' => 'Arab Saudi',
        'AE' => 'Uni Emirat Arab',
        'EG' => 'Mesir',
        'ZA' => 'Afrika Selatan',
        'NG' => 'Nigeria',
        'MX' => 'Meksiko',
        'AR' => 'Argentina',
    ];

    /**
     * Resolve the visitor's country from the current request.
     *
     * @return array{country_code: ?string, country_name: ?string, city: ?string}
     */
    public function fromRequest(?Request $request): array
    {
        $empty = ['country_code' => null, 'country_name' => null, 'city' => null];

        if (! $request) {
            return $empty;
        }

        $code = strtoupper(trim((string) $request->headers->get('CF-IPCountry')));

        // Cloudflare sends XX for unknown and T1 for Tor exit nodes.
        if ($code === '' || ! preg_match('/^[A-Z]{2}$/', $code) || in_array($code, ['XX', 'T1'], true)) {
            return $this->lookup($request->ip());
        }

        return [
            'country_code' => $code,
            'country_name' => self::COUNTRY_NAMES[$code] ?? $code,
            'city' => null,
        ];
    }

    /**
     * IP-only fallback. There is no IP database bundled, so this resolves
     * nothing except private/loopback ranges, which are useful in development.
     *
     * @return array{country_code: ?string, country_name: ?string, city: ?string}
     */
    public function lookup(?string $ip): array
    {
        $empty = ['country_code' => null, 'country_name' => null, 'city' => null];

        if (! $ip) {
            return $empty;
        }

        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return ['country_code' => 'ID', 'country_name' => 'Indonesia', 'city' => 'Localhost'];
        }

        return $empty;
    }
}
