<?php

namespace App\Services;

use App\Models\Click;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Base query scoped to a set of link ids and a link type.
     *
     * @param  array<int, int>  $linkIds
     */
    protected function base(array $linkIds, string $linkType)
    {
        return Click::query()
            ->where('link_type', $linkType)
            ->whereIn('link_id', $linkIds ?: [0]);
    }

    /**
     * High level counters for a set of links.
     *
     * @param  array<int, int>  $linkIds
     * @return array<string, int>
     */
    public function summary(array $linkIds, string $linkType = 'shortlink'): array
    {
        $today = Carbon::today();

        return [
            'total' => (clone $this->base($linkIds, $linkType))->count(),
            'today' => (clone $this->base($linkIds, $linkType))->where('created_at', '>=', $today)->count(),
            'week' => (clone $this->base($linkIds, $linkType))->where('created_at', '>=', $today->copy()->startOfWeek())->count(),
            'month' => (clone $this->base($linkIds, $linkType))->where('created_at', '>=', $today->copy()->startOfMonth())->count(),
        ];
    }

    /**
     * Daily click trend for the last N days, filled with zeros.
     *
     * @param  array<int, int>  $linkIds
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    public function trend(array $linkIds, int $days = 14, string $linkType = 'shortlink'): array
    {
        $start = Carbon::today()->subDays($days - 1);

        $rows = (clone $this->base($linkIds, $linkType))
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $labels = [];
        $data = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('M j');
            $data[] = (int) ($rows[$key] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Group counts by a column (device_type, browser_name, os_name, country_name, referrer_domain).
     *
     * @param  array<int, int>  $linkIds
     */
    public function breakdown(array $linkIds, string $column, string $linkType = 'shortlink', int $limit = 10): Collection
    {
        return (clone $this->base($linkIds, $linkType))
            ->selectRaw("COALESCE(NULLIF($column, ''), 'Unknown') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    /**
     * Clicks grouped by hour of day (0-23).
     *
     * @param  array<int, int>  $linkIds
     * @return array<int, int>
     */
    public function hourly(array $linkIds, string $linkType = 'shortlink'): array
    {
        $driver = DB::connection()->getDriverName();
        $expr = $driver === 'sqlite'
            ? "CAST(strftime('%H', created_at) AS INTEGER)"
            : 'HOUR(created_at)';

        $rows = (clone $this->base($linkIds, $linkType))
            ->selectRaw("$expr as h, COUNT(*) as c")
            ->groupBy('h')
            ->pluck('c', 'h');

        $out = [];
        for ($h = 0; $h < 24; $h++) {
            $out[$h] = (int) ($rows[$h] ?? 0);
        }

        return $out;
    }
}
