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
            'reporter_email' => $data['reporter_email'] ?? $request->user()?->email,
            'reported_url' => $data['reported_url'],
            'category' => $data['category'],
            'message' => $data['message'],
        ]);

        // Notify support. With the default `log` mailer this lands in the log;
        // configure SMTP in .env to deliver real email.
        try {
            Mail::raw(
                "Laporan baru #{$report->id}\n".
                "Kategori: {$report->category}\n".
                "URL: {$report->reported_url}\n".
                "Pelapor: ".($report->reporter_email ?: 'anonim')."\n\n".
                "Pesan:\n{$report->message}",
                function ($m) use ($report) {
                    $m->to(self::SUPPORT_EMAIL)
                        ->subject("[BeznLink] Laporan #{$report->id} - {$report->category}");
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email laporan: '.$e->getMessage());
        }

        return redirect()->route('report')->with('status', 'Terima kasih! Laporan kamu telah dikirim ke tim kami di '.self::SUPPORT_EMAIL.'.');
    }
}
