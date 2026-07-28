<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(protected AnalyticsService $analytics)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $shortlinkIds = $user->shortlinks()->pluck('id')->all();

        $summary = $this->analytics->summary($shortlinkIds);
        $trend = $this->analytics->trend($shortlinkIds, 14);

        $topLinks = $user->shortlinks()
            ->orderByDesc('click_count')
            ->limit(5)
            ->get();

        $recentLinks = $user->shortlinks()->latest()->limit(5)->get();

        $stats = [
            'shortlinks' => $user->shortlinks()->count(),
            'active' => $user->shortlinks()->where('is_active', true)->count(),
            'total_clicks' => $summary['total'],
            'has_biolink' => (bool) $user->biolink,
        ];

        return view('dashboard.index', compact('summary', 'trend', 'topLinks', 'recentLinks', 'stats'));
    }

    public function analytics(Request $request)
    {
        $user = $request->user();
        $ids = $user->shortlinks()->pluck('id')->all();

        $data = [
            'summary' => $this->analytics->summary($ids),
            'trend' => $this->analytics->trend($ids, 30),
            'devices' => $this->analytics->breakdown($ids, 'device_type'),
            'browsers' => $this->analytics->breakdown($ids, 'browser_name'),
            'os' => $this->analytics->breakdown($ids, 'os_name'),
            'countries' => $this->analytics->breakdown($ids, 'country_name'),
            'referrers' => $this->analytics->breakdown($ids, 'referrer_domain'),
            'hourly' => $this->analytics->hourly($ids),
        ];

        $topLinks = $user->shortlinks()->orderByDesc('click_count')->limit(10)->get();

        return view('dashboard.analytics', compact('data', 'topLinks'));
    }
}
