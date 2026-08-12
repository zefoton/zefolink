<?php

namespace App\Support;

use App\Models\DomainRequest;
use App\Models\LoginLog;
use App\Models\Report;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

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

            $errorsToday = self::countLogErrorsToday();

            return [
                'reports' => $abuse + $bug,
                'reports_abuse' => $abuse,
                'reports_bug' => $bug,
                'domain_requests' => $domainRequests,
                'errors_today' => $errorsToday,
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

    /**
     * Approximate count of ERROR-level log entries written today. Scans the
     * current daily log file rather than parsing the whole stack — good enough
     * for a sidebar badge.
     */
    protected static function countLogErrorsToday(): int
    {
        $logFile = storage_path('logs/laravel-'.now()->format('Y-m-d').'.log');

        if (! File::exists($logFile)) {
            return 0;
        }

        $contents = File::get($logFile);

        return preg_match_all('/\bERROR\b|\bCRITICAL\b|\bException\b|\bError\b/i', $contents);
    }
}
