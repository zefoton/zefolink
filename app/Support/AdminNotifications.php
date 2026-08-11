<?php

namespace App\Support;

use App\Models\DomainRequest;
use App\Models\Report;
use Illuminate\Support\Facades\Cache;

/**
 * Unread-work counters for the admin sidebar badges.
 *
 * "Unread" means work that still needs an admin: reports that are not resolved
 * and domain requests that are still pending review. Counted in a single query
 * per table and cached, so every admin page render costs at most two queries —
 * and zero on a warm cache. Mutating endpoints call flush().
 */
class AdminNotifications
{
    protected const CACHE_KEY = 'admin_notifications.counts';

    protected const TTL = 60;

    /**
     * @return array{reports: int, reports_abuse: int, reports_bug: int, domain_requests: int, total: int}
     */
    public static function counts(): array
    {
        return Cache::remember(self::CACHE_KEY, self::TTL, function (): array {
            $reports = Report::query()
                ->whereIn('status', ['open', 'reviewing'])
                ->selectRaw('type, COUNT(*) as total')
                ->groupBy('type')
                ->pluck('total', 'type');

            $abuse = (int) ($reports['abuse'] ?? 0);
            $bug = (int) ($reports['bug'] ?? 0);

            $domainRequests = DomainRequest::query()
                ->where('status', DomainRequest::STATUS_PENDING)
                ->count();

            return [
                'reports' => $abuse + $bug,
                'reports_abuse' => $abuse,
                'reports_bug' => $bug,
                'domain_requests' => $domainRequests,
                'total' => $abuse + $bug + $domainRequests,
            ];
        });
    }

    public static function get(string $key): int
    {
        return (int) (self::counts()[$key] ?? 0);
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
