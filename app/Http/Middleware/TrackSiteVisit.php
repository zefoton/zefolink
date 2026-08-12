<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use App\Services\ClickTracker;
use App\Support\IpAnonymizer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records anonymized visits to public pages for the admin site-analytics
 * dashboard. Only GET 200 HTML responses are tracked; bots and crawlers are
 * skipped. The page must never fail because of tracking.
 */
class TrackSiteVisit
{
    private const BOT_PATTERNS = [
        'bot', 'crawler', 'spider', 'slurp', 'bingpreview', 'googlebot',
        'bingbot', 'ahrefs', 'semrush', 'petalbot', 'yandex', 'baidu',
        'facebookexternalhit', 'twitterbot', 'whatsapp', 'telegrambot',
        'headless', 'preflight', 'curl', 'wget', 'python-requests', 'go-http-client',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === Response::HTTP_OK) {
            $this->record($request);
        }

        return $response;
    }

    protected function record(Request $request): void
    {
        $ua = (string) $request->userAgent();

        if ($this->isBot($ua)) {
            return;
        }

        try {
            $parsed = app(ClickTracker::class)->parseUserAgent($ua);
            $referrer = $request->headers->get('referer');

            SiteVisit::create([
                'path' => Str::limit($request->path(), 255),
                'referrer_domain' => $referrer
                    ? Str::limit((string) parse_url($referrer, PHP_URL_HOST), 190)
                    : null,
                'ip_address' => IpAnonymizer::anonymize($request->ip()),
                'device_type' => $parsed['device_type'],
                'browser_name' => $parsed['browser_name'] === 'Unknown' ? '' : $parsed['browser_name'],
                'browser_version' => $parsed['browser_version'],
                'os_name' => $parsed['os_name'] === 'Unknown' ? '' : $parsed['os_name'],
                'os_version' => $parsed['os_version'],
                'user_agent' => Str::limit($ua, 500),
            ]);
        } catch (\Throwable) {
            // Never break the page because of analytics.
        }
    }

    protected function isBot(string $ua): bool
    {
        if ($ua === '') {
            return true;
        }

        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains(Str::lower($ua), $pattern)) {
                return true;
            }
        }

        return false;
    }
}
