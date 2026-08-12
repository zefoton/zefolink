<?php

namespace App\Services;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\DomainRequest;
use App\Models\Report;
use App\Models\Shortlink;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Site-wide analytics for the admin panel.
 *
 * Everything is scoped to a rolling window (7/30/90 days) so the numbers on the
 * page and the numbers in the charts always describe the same period. Comparison
 * figures use the immediately preceding window of equal length.
 */
class SiteAnalyticsService
{
    /** Selectable windows, in days. */
    public const RANGES = [7 => '7 hari', 30 => '30 hari', 90 => '90 hari'];

    public const DEFAULT_RANGE = 30;

    public static function resolveRange(mixed $value): int
    {
        $days = (int) $value;

        return array_key_exists($days, self::RANGES) ? $days : self::DEFAULT_RANGE;
    }

    /**
     * The whole analytics payload for a given window.
     *
     * @return array<string, mixed>
     */
    public function overview(int $days): array
    {
        $days = self::resolveRange($days);

        $end = Carbon::now();
        $start = Carbon::today()->subDays($days - 1)->startOfDay();
        $prevStart = $start->copy()->subDays($days);
        $prevEnd = $start->copy();

        return [
            'range' => $days,
            'period' => ['start' => $start->copy(), 'end' => $end->copy()],
            'kpis' => $this->kpis($start, $end, $prevStart, $prevEnd),
            'lifetime' => $this->lifetime(),
            'trends' => $this->trends($start, $days),
            'breakdowns' => $this->breakdowns($start, $end),
            'traffic' => $this->traffic($start, $end),
            'engagement' => $this->engagement($start, $end),
            'moderation' => $this->moderation(),
        ];
    }

    /**
     * Headline numbers with a period-over-period comparison. The previous
     * window is [prevStart, prevEnd) — a half-open range so "today" never
     * leaks into "yesterday".
     *
     * @return array<string, array{value: int, prev: int, change: array{pct: float, dir: string}}>
     */
    protected function kpis(Carbon $start, Carbon $end, Carbon $prevStart, Carbon $prevEnd): array
    {
        $window = fn (Builder $q, Carbon $from, Carbon $to) => $q->whereBetween('created_at', [$from, $to]);

        $metrics = [
            'visits' => fn () => SiteVisit::query(),
            'visitors' => fn () => SiteVisit::query(),
            'registrations' => fn () => User::query(),
            'shortlinks' => fn () => Shortlink::query(),
            'clicks' => fn () => Click::query(),
        ];

        $out = [];

        foreach ($metrics as $key => $factory) {
            $count = function (Carbon $from, Carbon $to) use ($factory, $key, $window): int {
                $query = $window($factory(), $from, $to);

                // "Visitors" is a distinct count over already-anonymised IPs
                // (last octet zeroed), so it is an approximation by design.
                return $key === 'visitors'
                    ? (int) $query->distinct()->count('ip_address')
                    : (int) $query->count();
            };

            $value = $count($start, $end);
            $prev = $count($prevStart, $prevEnd);

            $out[$key] = [
                'value' => $value,
                'prev' => $prev,
                'change' => $this->pctChange($value, $prev),
            ];
        }

        return $out;
    }

    /**
     * All-time totals — context for the windowed KPIs above.
     *
     * @return array<string, int>
     */
    protected function lifetime(): array
    {
        return [
            'users' => User::count(),
            'shortlinks' => Shortlink::count(),
            'biolinks' => Biolink::count(),
            'clicks' => Click::count(),
            'visits' => SiteVisit::count(),
            'active_shortlinks' => Shortlink::where('is_active', true)->count(),
        ];
    }

    /**
     * Daily series for the window, zero-filled.
     *
     * @return array<string, array{labels: array<int, string>, data: array<int, int>}>
     */
    protected function trends(Carbon $start, int $days): array
    {
        return [
            'visits' => $this->dailySeries('site_visits', $start, $days),
            'registrations' => $this->dailySeries('users', $start, $days),
            'clicks' => $this->dailySeries('clicks', $start, $days),
            'shortlinks' => $this->dailySeries('shortlinks', $start, $days),
        ];
    }

    /**
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    protected function dailySeries(string $table, Carbon $start, int $days): array
    {
        $rows = DB::table($table)
            ->selectRaw("to_char(date(created_at), 'YYYY-MM-DD') as day, count(*) as total")
            ->where('created_at', '>=', $start)
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $data = [];

        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $day;
            $data[] = (int) ($rows[$day] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Audience composition for the window.
     *
     * @return array<string, array<string, int>>
     */
    protected function breakdowns(Carbon $start, Carbon $end): array
    {
        return [
            'devices' => $this->groupCount(SiteVisit::query(), 'device_type', $start, $end, 'unknown', 5),
            'browsers' => $this->groupCount(SiteVisit::query(), 'browser_name', $start, $end, 'Unknown', 8),
            'os' => $this->groupCount(SiteVisit::query(), 'os_name', $start, $end, 'Unknown', 8),
            'click_devices' => $this->groupCount(Click::query(), 'device_type', $start, $end, 'unknown', 5),
            'countries' => $this->groupCount(Click::query(), 'country_name', $start, $end, 'Tidak diketahui', 8),
        ];
    }

    /**
     * Columns allowed in groupCount(); interpolated into raw SQL so it must
     * never accept user input.
     */
    protected const GROUPABLE = [
        'device_type', 'browser_name', 'os_name', 'country_name', 'referrer_domain', 'path',
    ];

    /**
     * @return array<string, int>
     */
    protected function groupCount(Builder $query, string $column, Carbon $start, Carbon $end, string $fallback, int $limit): array
    {
        if (! in_array($column, self::GROUPABLE, true)) {
            throw new \InvalidArgumentException("Kolom tidak diizinkan: {$column}");
        }

        return $query
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("COALESCE(NULLIF({$column}, ''), ?) as label, count(*) as total", [$fallback])
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit($limit)
            ->pluck('total', 'label')
            ->map(fn ($v) => (int) $v)
            ->toArray();
    }

    /**
     * Where the traffic lands and where it comes from, plus the hourly and
     * weekday distribution.
     *
     * @return array<string, mixed>
     */
    protected function traffic(Carbon $start, Carbon $end): array
    {
        $hourly = SiteVisit::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('EXTRACT(HOUR FROM created_at)::int as hr, count(*) as total')
            ->groupBy('hr')
            ->pluck('total', 'hr');

        $weekday = SiteVisit::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('EXTRACT(ISODOW FROM created_at)::int as dow, count(*) as total')
            ->groupBy('dow')
            ->pluck('total', 'dow');

        return [
            'top_pages' => SiteVisit::query()
                ->whereBetween('created_at', [$start, $end])
                ->selectRaw('path, count(*) as total')
                ->groupBy('path')
                ->orderByDesc('total')
                ->limit(10)
                ->get(),
            'referrers' => $this->groupCount(SiteVisit::query(), 'referrer_domain', $start, $end, '(langsung)', 10),
            'click_referrers' => $this->groupCount(Click::query(), 'referrer_domain', $start, $end, '(langsung)', 10),
            'hourly' => collect(range(0, 23))->mapWithKeys(fn (int $h) => [$h => (int) ($hourly[$h] ?? 0)])->toArray(),
            'weekday' => collect(range(1, 7))->mapWithKeys(fn (int $d) => [$d => (int) ($weekday[$d] ?? 0)])->toArray(),
        ];
    }

    /**
     * Product-health numbers: what users actually do with the app.
     *
     * @return array<string, mixed>
     */
    protected function engagement(Carbon $start, Carbon $end): array
    {
        $visits = SiteVisit::whereBetween('created_at', [$start, $end])->count();
        $registrations = User::whereBetween('created_at', [$start, $end])->count();

        $totalShortlinks = Shortlink::count();
        $totalClicks = Click::count();

        $withClicks = Shortlink::where('click_count', '>', 0)->count();

        return [
            // Rough funnel signal: registrations per 100 tracked page visits.
            'visit_to_signup' => $visits > 0 ? round($registrations / $visits * 100, 2) : 0.0,
            'avg_clicks_per_link' => $totalShortlinks > 0 ? round($totalClicks / $totalShortlinks, 2) : 0.0,
            'links_with_clicks_pct' => $totalShortlinks > 0 ? round($withClicks / $totalShortlinks * 100, 1) : 0.0,
            'active_users_7d' => User::where('last_login_at', '>=', Carbon::now()->subDays(7))->count(),
            'active_users_30d' => User::where('last_login_at', '>=', Carbon::now()->subDays(30))->count(),
            'never_logged_in' => User::whereNull('last_login_at')->count(),
            'anonymous_links' => Shortlink::whereNull('user_id')->count(),
            'password_protected' => Shortlink::whereNotNull('password')->count(),
            'expiring_links' => Shortlink::whereNotNull('expires_at')->count(),
            'top_links' => Shortlink::with('user')
                ->orderByDesc('click_count')
                ->limit(10)
                ->get(['id', 'short_code', 'original_url', 'click_count', 'user_id', 'domain_id']),
            // has() rather than having() — Postgres cannot filter on a select
            // alias inside HAVING (the withCount subquery).
            'top_creators' => User::withCount('shortlinks')
                ->has('shortlinks')
                ->orderByDesc('shortlinks_count')
                ->limit(10)
                ->get(['id', 'name', 'username', 'email']),
        ];
    }

    /**
     * Moderation backlog — mirrors the sidebar badges.
     *
     * @return array<string, int>
     */
    protected function moderation(): array
    {
        return [
            'reports_open' => Report::where('status', 'open')->count(),
            'reports_reviewing' => Report::where('status', 'reviewing')->count(),
            'reports_resolved' => Report::where('status', 'resolved')->count(),
            'reports_abuse' => Report::where('type', 'abuse')->count(),
            'reports_bug' => Report::where('type', 'bug')->count(),
            'domain_requests_pending' => DomainRequest::where('status', DomainRequest::STATUS_PENDING)->count(),
            'domain_requests_verified' => DomainRequest::where('status', DomainRequest::STATUS_VERIFIED)->count(),
        ];
    }

    /**
     * @return array{pct: float, dir: string}
     */
    public function pctChange(int $current, int $previous): array
    {
        if ($previous <= 0) {
            return ['pct' => $current > 0 ? 100.0 : 0.0, 'dir' => $current > 0 ? 'up' : 'flat'];
        }

        $pct = round(($current - $previous) / $previous * 100, 1);

        return ['pct' => abs($pct), 'dir' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat')];
    }
}
