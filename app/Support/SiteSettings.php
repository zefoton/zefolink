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
        try {
            if (Cache::has(self::CACHE_KEY)) {
                return Cache::get(self::CACHE_KEY);
            }

            $values = Setting::query()
                ->pluck('value', 'key')
                ->map(fn (mixed $value): mixed => $value)
                ->all();

            Cache::put(self::CACHE_KEY, $values, 3600);

            return $values;
        } catch (\Throwable) {
            // DB or cache table not ready yet (e.g. during early boot/migration).
            return [];
        }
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
     * The canonical base URL used to build short links and public assets.
     * Controlled directly from the admin panel (/admin/settings).
     * Defaults to the current request IP/host, or APP_URL.
     */
    public static function baseUrl(): string
    {
        $setting = self::get('base_url');

        if (!empty($setting)) {
            return rtrim((string) $setting, '/');
        }

        try {
            if (app()->bound('request') && request()?->getHost()) {
                return rtrim(request()->getSchemeAndHttpHost(), '/');
            }
        } catch (\Throwable) {
            // DB not ready or running in console/testing
        }

        return rtrim(config('app.url', 'http://127.0.0.1:9090'), '/');
    }

    /**
     * The base URL without the scheme, e.g. "mysrc.me" - handy for UI labels.
     */
    public static function baseHost(): string
    {
        return (string) preg_replace('#^https?://#', '', self::baseUrl());
    }

    /**
     * GitHub repository URL configured from the admin panel (/admin/settings).
     */
    public static function githubUrl(): string
    {
        return trim((string) self::get('github_url', config('shortlink.github_url', '')));
    }

    /**
     * Cloudflare Turnstile toggle (default false). Controlled in /admin/settings.
     */
    public static function turnstileEnabled(): bool
    {
        $val = self::get('turnstile_enabled', null);
        if ($val === null) {
            return (bool) config('turnstile.enabled', false);
        }

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
    }

    public static function turnstileSiteKey(): string
    {
        $val = (string) self::get('turnstile_site_key', '');

        return $val !== '' ? $val : (string) config('turnstile.site_key', '');
    }

    public static function turnstileSecret(): string
    {
        $val = (string) self::get('turnstile_secret', '');

        return $val !== '' ? $val : (string) config('turnstile.secret', '');
    }

    /**
     * Email OTP verification toggle on registration (default false).
     * When false, newly registered users are created and logged in immediately.
     */
    public static function emailOtpEnabled(): bool
    {
        $val = self::get('email_otp_enabled', null);
        if ($val === null) {
            return false;
        }

        return filter_var($val, FILTER_VALIDATE_BOOLEAN);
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
        return (string) self::get('app_name', config('app.name', 'mysrc - Zefolink'));
    }

    public static function tagline(): string
    {
        return (string) self::get('app_tagline', 'Platform Shortlink & Biolink Open-Source oleh Zefoton Technologies');
    }

    /**
     * Apply dynamic mail server configuration stored in settings.
     */
    public static function applyMailConfig(): void
    {
        $mailer = self::get('mail_mailer');
        if (! $mailer) {
            return;
        }

        config(['mail.default' => $mailer]);

        if ($mailer === 'smtp') {
            $encryption = self::get('mail_encryption');
            if ($encryption === 'none' || $encryption === 'null' || empty($encryption)) {
                $encryption = null;
            }

            config([
                'mail.mailers.smtp.host' => self::get('mail_host', config('mail.mailers.smtp.host')),
                'mail.mailers.smtp.port' => (int) self::get('mail_port', config('mail.mailers.smtp.port', 587)),
                'mail.mailers.smtp.encryption' => $encryption,
                'mail.mailers.smtp.username' => self::get('mail_username', config('mail.mailers.smtp.username')),
                'mail.mailers.smtp.password' => self::get('mail_password', config('mail.mailers.smtp.password')),
            ]);
        }

        if ($fromAddress = self::get('mail_from_address')) {
            config(['mail.from.address' => $fromAddress]);
        }

        if ($fromName = self::get('mail_from_name')) {
            config(['mail.from.name' => $fromName]);
        }

        if (app()->bound('mail.manager')) {
            try {
                \Illuminate\Support\Facades\Mail::purge();
            } catch (\Throwable) {
                // Ignore if not initialized yet
            }
        }
    }
}
