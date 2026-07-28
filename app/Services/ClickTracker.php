<?php

namespace App\Services;

use App\Models\Click;
use Illuminate\Http\Request;

class ClickTracker
{
    public function __construct(protected GeoipService $geoip)
    {
    }

    /**
     * Record a click for a given link.
     */
    public function record(int $linkId, string $linkType, Request $request): Click
    {
        $agent = $request->userAgent() ?? '';
        $ua = $this->parseUserAgent($agent);
        $referrer = $request->headers->get('referer');
        $geo = $this->geoip->lookup($request->ip());

        return Click::create([
            'link_id' => $linkId,
            'link_type' => $linkType,
            'ip_address' => $this->anonymizeIp($request->ip()),
            'country_code' => $geo['country_code'] ?? null,
            'country_name' => $geo['country_name'] ?? null,
            'city' => $geo['city'] ?? null,
            'device_type' => $ua['device_type'],
            'browser_name' => $ua['browser_name'],
            'browser_version' => $ua['browser_version'],
            'os_name' => $ua['os_name'],
            'os_version' => $ua['os_version'],
            'referrer_url' => $referrer,
            'referrer_domain' => $referrer ? parse_url($referrer, PHP_URL_HOST) : null,
            'user_agent' => $agent,
        ]);
    }

    /**
     * Anonymize an IP by zeroing the last octet (IPv4) / segment (IPv6).
     */
    public function anonymizeIp(?string $ip): ?string
    {
        if (! $ip) {
            return null;
        }

        if (str_contains($ip, '.')) {
            $parts = explode('.', $ip);
            $parts[count($parts) - 1] = '0';

            return implode('.', $parts);
        }

        if (str_contains($ip, ':')) {
            $parts = explode(':', $ip);
            $parts[count($parts) - 1] = '0';

            return implode(':', $parts);
        }

        return $ip;
    }

    /**
     * Lightweight user-agent parser (no external dependency).
     *
     * @return array<string, string>
     */
    public function parseUserAgent(string $ua): array
    {
        $result = [
            'device_type' => 'desktop',
            'browser_name' => 'Unknown',
            'browser_version' => '',
            'os_name' => 'Unknown',
            'os_version' => '',
        ];

        // Device type
        if (preg_match('/iPad|Tablet|PlayBook|Silk|(Android(?!.*Mobile))/i', $ua)) {
            $result['device_type'] = 'tablet';
        } elseif (preg_match('/Mobile|iPhone|iPod|Android.*Mobile|Windows Phone|BlackBerry/i', $ua)) {
            $result['device_type'] = 'mobile';
        }

        // OS
        if (preg_match('/Windows NT ([0-9.]+)/i', $ua, $m)) {
            $result['os_name'] = 'Windows';
            $result['os_version'] = $m[1];
        } elseif (preg_match('/iPhone OS ([0-9_]+)/i', $ua, $m)) {
            $result['os_name'] = 'iOS';
            $result['os_version'] = str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Mac OS X ([0-9_.]+)/i', $ua, $m)) {
            $result['os_name'] = 'macOS';
            $result['os_version'] = str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Android ([0-9.]+)/i', $ua, $m)) {
            $result['os_name'] = 'Android';
            $result['os_version'] = $m[1];
        } elseif (preg_match('/Linux/i', $ua)) {
            $result['os_name'] = 'Linux';
        }

        // Browser (order matters: Edge/Opera before Chrome, Chrome before Safari)
        if (preg_match('/Edg(?:e|A|iOS)?\/([0-9.]+)/i', $ua, $m)) {
            $result['browser_name'] = 'Edge';
            $result['browser_version'] = $m[1];
        } elseif (preg_match('/OPR\/([0-9.]+)/i', $ua, $m) || preg_match('/Opera\/([0-9.]+)/i', $ua, $m)) {
            $result['browser_name'] = 'Opera';
            $result['browser_version'] = $m[1];
        } elseif (preg_match('/Firefox\/([0-9.]+)/i', $ua, $m)) {
            $result['browser_name'] = 'Firefox';
            $result['browser_version'] = $m[1];
        } elseif (preg_match('/Chrome\/([0-9.]+)/i', $ua, $m)) {
            $result['browser_name'] = 'Chrome';
            $result['browser_version'] = $m[1];
        } elseif (preg_match('/Version\/([0-9.]+).*Safari/i', $ua, $m)) {
            $result['browser_name'] = 'Safari';
            $result['browser_version'] = $m[1];
        }

        return $result;
    }
}
