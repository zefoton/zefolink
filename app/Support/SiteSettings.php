<?php

namespace App\Support;

use App\Models\Domain;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Admin-managed site configuration.
 *
 * Everything here can be edited from the admin panel (settings + domains pages)
 * and is cached to avoid a query per view/request. The admin panel is the source
 * of truth in production; env/config values are only the final fallback.
 */
class SiteSettings
{
    protected const CACHE_KEY = 'site_settings.all';

    /**
     * All settings as a key => value map (values are JSON-decoded).
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        if (Cache::has(self::CACHE_KEY)) {
            return Cache::get(self::CACHE_KEY);
        }

        try {
            $values = Setting::query()
                ->pluck('value', 'key')
                ->map(fn (mixed $value): mixed => $value)
                ->all();
        } catch (\Throwable) {
            // DB not ready yet (e.g. during early boot); never cache the failure.
            return [];
        }

        Cache::put(self::CACHE_KEY, $values, 3600);

        return $values;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::all()[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * The canonical base URL used to build short links. Precedence:
     *
     *   1. primary verified system domain
     *   2. admin "base_url" setting
     *   3. config('shortlink.base_url') → SHORTLINK_BASE_URL env → APP_URL
     */
    public static function baseUrl(): string
    {
        try {
            $primary = Domain::query()
                ->where('is_primary', true)
                ->where('is_verified', true)
                ->whereNull('user_id')
                ->first();
        } catch (\Throwable) {
            // DB not ready yet (e.g. during early boot or when no migrations ran).
            $primary = null;
        }

        if ($primary) {
            return $primary->baseUrl();
        }

        $setting = self::get('base_url');

        if ($setting) {
            return (string) $setting;
        }

        return config('shortlink.base_url') ?: config('app.url', 'http://localhost');
    }

    /**
     * The base URL without the scheme, e.g. "bezn.me" — handy for UI labels.
     */
    public static function baseHost(): string
    {
        return (string) preg_replace('#^https?://#', '', self::baseUrl());
    }

    /**
     * The CNAME target users must point their custom domain at. Shown in the
     * Req Domain guide and used by live DNS verification. Precedence:
     *
     *   1. admin "cname_target" setting (edited on the admin Domains page)
     *   2. config('shortlink.cname_target') → SHORTLINK_CNAME_TARGET env
     *   3. the host of the effective base URL
     *
     * When the main domain sits behind a CDN such as Cloudflare, set an alias
     * DNS-only host that resolves straight to the origin (e.g. "origin.bezn.me")
     * so custom domains reach the app instead of the CDN edge (Error 1014).
     */
    public static function cnameTarget(): string
    {
        $setting = self::get('cname_target');

        if ($setting) {
            return strtolower((string) preg_replace('#^https?://#', '', $setting));
        }

        $configured = config('shortlink.cname_target');

        if ($configured) {
            return strtolower((string) preg_replace('#^https?://#', '', $configured));
        }

        return self::baseHost();
    }

    /**
     * Fixed anonymous links time-to-live in days. Hardcoded to 90 (3 months)
     * in config/shortlink.php — intentionally not editable from the admin panel.
     */
    public static function anonymousTtlDays(): int
    {
        return (int) config('shortlink.anonymous_ttl_days', 90);
    }

    /**
     * Anonymous TTL rounded to whole months for display purposes.
     */
    public static function anonymousTtlMonths(): int
    {
        return max(1, (int) round(self::anonymousTtlDays() / 30));
    }

    public static function name(): string
    {
        return (string) self::get('app_name', config('app.name'));
    }

    public static function tagline(): string
    {
        return (string) self::get('app_tagline', '');
    }

    /**
     * Raw ad HTML/JS injected on the splash (redirect) page only. Empty string
     * means ads are disabled. Managed from the admin panel settings page.
     */
    public static function splashAd(): string
    {
        return (string) self::get('splash_ad_code', '');
    }
}
