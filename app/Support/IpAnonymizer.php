<?php

namespace App\Support;

/**
 * Privacy-first IP handling: zero out the last octet (IPv4) or segment (IPv6)
 * before any value is persisted.
 */
class IpAnonymizer
{
    public static function anonymize(?string $ip): ?string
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
}
