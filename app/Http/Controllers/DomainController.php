<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DomainController extends Controller
{
    /**
     * Guard every action behind the "can use custom domains" plan check.
     */
    protected function ensureAllowed(Request $request): void
    {
        abort_unless($request->user()->canUseCustomDomains(), 403,
            'Custom domain hanya tersedia untuk paket berbayar (Business).');
    }

    public function index(Request $request)
    {
        $allowed = $request->user()->canUseCustomDomains();
        $domains = $allowed
            ? $request->user()->domains()->latest()->get()
            : collect();

        return view('dashboard.domains.index', compact('domains', 'allowed'));
    }

    public function store(Request $request)
    {
        $this->ensureAllowed($request);

        $data = $request->validate([
            'host' => [
                'required', 'string', 'max:255',
                // Basic hostname shape: labels separated by dots, no scheme/path.
                'regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/',
                Rule::unique('domains', 'host'),
            ],
            'scheme' => ['nullable', Rule::in(['http', 'https'])],
        ], [
            'host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'host.unique' => 'Domain ini sudah terdaftar.',
        ]);

        $host = Str::lower($data['host']);

        $domain = $request->user()->domains()->create([
            'host' => $host,
            'scheme' => $data['scheme'] ?? 'https',
            'is_verified' => config('shortlink.auto_verify_domains', false),
            'verified_at' => config('shortlink.auto_verify_domains', false) ? now() : null,
        ]);

        $message = $domain->is_verified
            ? "Domain {$host} ditambahkan & otomatis terverifikasi."
            : "Domain {$host} ditambahkan. Tambahkan DNS TXT lalu klik Verifikasi.";

        return redirect()->route('domains.index')->with('status', $message);
    }

    /**
     * Verify domain ownership via a DNS TXT record lookup.
     */
    public function verify(Request $request, Domain $domain)
    {
        $this->ensureAllowed($request);
        abort_unless($domain->user_id === $request->user()->id, 403);

        if (config('shortlink.auto_verify_domains', false)) {
            $domain->update(['is_verified' => true, 'verified_at' => now()]);

            return back()->with('status', "Domain {$domain->host} terverifikasi (mode otomatis).");
        }

        $records = @dns_get_record($domain->host, DNS_TXT) ?: [];
        $values = array_map(fn ($r) => $r['txt'] ?? '', $records);

        if (! in_array($domain->expectedTxt(), $values, true)) {
            throw ValidationException::withMessages([
                'host' => 'TXT record belum ditemukan. Pastikan DNS sudah menyebar (bisa perlu beberapa menit).',
            ]);
        }

        $domain->update(['is_verified' => true, 'verified_at' => now()]);

        return back()->with('status', "Domain {$domain->host} berhasil diverifikasi! 🎉");
    }

    public function destroy(Request $request, Domain $domain)
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $domain->delete(); // Attached shortlinks fall back to the base domain.

        return redirect()->route('domains.index')->with('status', 'Domain dihapus.');
    }
}
