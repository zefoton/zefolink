<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Every first path segment the application already owns.
 *
 * A short code lives at the root (`mysrc.me/{code}`), so it may never equal a
 * segment that a real route answers first — otherwise the link is created
 * successfully but can never redirect. The list is derived from the live route
 * table instead of being hand-maintained, so adding a page to routes/web.php
 * automatically protects it.
 */
class ReservedPaths
{
    /**
     * Segments that are not routes today but must stay free: web server paths,
     * asset directories, and names we may want to claim later.
     *
     * @var array<int, string>
     */
    protected const EXTRA = [
        'assets', 'build', 'css', 'js', 'img', 'images', 'fonts', 'media',
        'static', 'public', 'vendor', 'favicon', 'favicon.ico', 'robots.txt',
        'sitemap', 'sitemap.xml', 'well-known', 'health', 'status', 'metrics',
        'auth', 'oauth', 'sso', 'signin', 'sign-in', 'signup', 'sign-up',
        'account', 'accounts', 'user', 'users', 'me', 'my', 'billing',
        'checkout', 'subscribe', 'plans', 'plan', 'upgrade', 'invoice',
        'about', 'blog', 'news', 'help', 'support', 'faq', 'legal', 'abuse',
        'dmca', 'security', 'careers', 'press', 'partners', 'affiliate',
        'mail', 'email', 'webmail', 'ftp', 'cdn', 'www', 'ns1', 'ns2',
        'download', 'downloads', 'upload', 'uploads', 'files', 'file',
        'qr', 'link', 'links', 'short', 'shorten', 'biolink', 'bio', 'l', 'b',
        'app', 'apps', 'mobile', 'android', 'ios', 'desktop',
        'test', 'testing', 'debug', 'telescope', 'horizon', 'pulse', 'nova',
        'null', 'undefined', 'true', 'false',
    ];

    /**
     * Memoized list of reserved segments (see {@see all()}).
     *
     * @var array<int, string>|null
     */
    protected static ?array $cache = null;

    /**
     * All reserved segments, lowercased and deduplicated.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        if (static::$cache !== null) {
            return static::$cache;
        }

        return static::$cache = array_values(array_unique(array_merge(
            static::fromRoutes(),
            static::EXTRA,
        )));
    }

    /**
     * Forget the memoized list — used by tests that register extra routes.
     */
    public static function flush(): void
    {
        static::$cache = null;
    }

    /**
     * Whether the given code is reserved (case-insensitive).
     */
    public static function contains(string $value): bool
    {
        return in_array(Str::lower(trim($value)), static::all(), true);
    }

    /**
     * First URI segment of every registered route, ignoring wildcards.
     *
     * `/{code}` and `/@{username}` are the catch-alls we are protecting, so
     * segments containing a route parameter are skipped.
     *
     * @return array<int, string>
     */
    protected static function fromRoutes(): array
    {
        $segments = [];

        foreach (Route::getRoutes() as $route) {
            $uri = trim($route->uri(), '/');

            if ($uri === '' || $uri === '/') {
                continue;
            }

            $first = Str::lower(explode('/', $uri)[0]);

            if ($first === '' || str_contains($first, '{') || str_starts_with($first, '@')) {
                continue;
            }

            $segments[] = $first;
        }

        return $segments;
    }
}
