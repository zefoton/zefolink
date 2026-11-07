<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsExportService;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public const SUPPORT_EMAIL = 'support@beznproject.com';

    public function __construct(protected AnalyticsService $analytics) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $shortlinkIds = $user->shortlinks()->pluck('id')->all();

        $summary = $this->analytics->summary($shortlinkIds);
        $trend = $this->analytics->trend($shortlinkIds, 14);

        $topLinks = $user->shortlinks()
            ->with('domain')
            ->orderByDesc('click_count')
            ->limit(5)
            ->get();

        $recentLinks = $user->shortlinks()->with('domain')->latest()->limit(5)->get();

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

        $topLinks = $user->shortlinks()->with('domain')->orderByDesc('click_count')->limit(10)->get();

        return view('dashboard.analytics', compact('data', 'topLinks'));
    }

    /**
     * Export analytics for all of the user's shortlinks (CSV or PDF).
     */
    public function export(Request $request, AnalyticsExportService $exporter)
    {
        $ids = $request->user()->shortlinks()->pluck('id')->all();

        $sections = $exporter->sections($ids, 'shortlink');

        return $exporter->respond($request, 'analytics-semua-shortlink', $sections, 'Analytics Semua Shortlink');
    }

    public function reports(Request $request)
    {
        $user = $request->user();
        $reports = $user->reports()->latest()->paginate(10);

        $counts = [
            'open' => $user->reports()->where('status', 'open')->count(),
            'reviewing' => $user->reports()->where('status', 'reviewing')->count(),
            'resolved' => $user->reports()->where('status', 'resolved')->count(),
        ];

        return view('dashboard.reports', compact('reports', 'counts'));
    }

    /**
     * User-facing audit trail: login history + activity log (tab-based).
     * Data is scoped to the authenticated user only.
     */
    public function logs(Request $request)
    {
        $user = $request->user();
        $tab = $request->query('tab', 'login');

        $loginLogs = $user->loginLogs()
            ->latest()
            ->limit(100)
            ->get();

        $activityLogs = $user->activityLogs()
            ->latest()
            ->limit(100)
            ->get();

        return view('dashboard.logs.index', compact('loginLogs', 'activityLogs', 'tab'));
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'reported_url' => ['required', 'string', 'max:2048'],
            'category' => ['required', Rule::in(['spam', 'phishing', 'malware', 'abuse', 'copyright', 'other'])],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $report = $request->user()->reports()->create([
            'type' => 'abuse',
            'reporter_email' => $request->user()->email,
            'reported_url' => $data['reported_url'],
            'category' => $data['category'],
            'message' => $data['message'],
        ]);

        try {
            Mail::raw(
                "Laporan baru #{$report->id} (dari dashboard user)\n".
                "Tipe: {$report->type}\n".
                "Kategori: {$report->category}\n".
                "URL: {$report->reported_url}\n".
                "Pelapor: {$report->reporter_email}\n\n".
                "Pesan:\n{$report->message}",
                function ($m) use ($report) {
                    $m->to(self::SUPPORT_EMAIL)
                        ->subject("[mysrc.me] Laporan #{$report->id} - {$report->category}");
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email laporan: '.$e->getMessage());
        }

        return redirect()->route('reports.index')
            ->with('status', "Laporan #{$report->id} berhasil dikirim. Progresnya bisa kamu pantau di halaman ini.");
    }
}
