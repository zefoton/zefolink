<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public const SUPPORT_EMAIL = 'support@beznproject.com';

    public function create()
    {
        return view('public.report');
    }

    /**
     * Public "Laporkan Bug/Error" form — same flow as abuse reports but for
     * technical problems. Admin reviews and solves it at /admin/reports.
     */
    public function createBug()
    {
        return view('public.report-bug');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reporter_email' => ['nullable', 'email', 'max:255'],
            'reported_url' => ['required', 'string', 'max:2048'],
            'category' => ['required', Rule::in(['spam', 'phishing', 'malware', 'abuse', 'copyright', 'other'])],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'cf-turnstile-response' => ['turnstile'],
        ]);

        $report = Report::create([
            'user_id' => $request->user()?->id,
            'type' => 'abuse',
            'reporter_email' => $data['reporter_email'] ?? $request->user()?->email,
            'reported_url' => $data['reported_url'],
            'category' => $data['category'],
            'message' => $data['message'],
        ]);

        $this->notifySupport($report);

        return redirect()->route('report')->with('status', 'Terima kasih! Laporan kamu telah dikirim ke tim kami di '.self::SUPPORT_EMAIL.'.');
    }

    public function storeBug(Request $request)
    {
        $data = $request->validate([
            'reporter_email' => ['nullable', 'email', 'max:255'],
            'reported_url' => ['nullable', 'string', 'max:2048'],
            'category' => ['required', Rule::in(array_keys(Report::BUG_CATEGORIES))],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'cf-turnstile-response' => ['turnstile'],
        ]);

        $report = Report::create([
            'user_id' => $request->user()?->id,
            'type' => 'bug',
            'reporter_email' => $data['reporter_email'] ?? $request->user()?->email,
            'reported_url' => $data['reported_url'] ?? ($request->user()?->email ?? ''),
            'category' => $data['category'],
            'message' => $data['message'],
        ]);

        $this->notifySupport($report);

        return redirect()->route('report.bug')->with('status', 'Terima kasih! Laporan bug kamu telah dikirim ke tim kami di '.self::SUPPORT_EMAIL.'.');
    }

    protected function notifySupport(Report $report): void
    {
        $label = $report->type === 'bug' ? 'Bug' : 'Laporan';
        $url = $report->reported_url !== '' ? $report->reported_url : '—';

        // Notify support. With the default `log` mailer this lands in the log;
        // configure SMTP in .env to deliver real email.
        try {
            Mail::raw(
                "{$label} baru #{$report->id}\n".
                "Tipe: {$report->type}\n".
                "Kategori: {$report->category}\n".
                "URL: {$url}\n".
                'Pelapor: '.($report->reporter_email ?: 'anonim')."\n\n".
                "Pesan:\n{$report->message}",
                function ($m) use ($report, $label) {
                    $m->to(self::SUPPORT_EMAIL)
                        ->subject("[mysrc.me] {$label} #{$report->id} - {$report->category}");
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email laporan: '.$e->getMessage());
        }
    }
}
