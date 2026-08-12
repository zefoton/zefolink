<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DomainController extends Controller
{
    public function index()
    {
        // Halaman ini khusus domain sistem; domain user dikelola di /admin/domain-requests.
        $domains = Domain::with('user')->whereNull('user_id')->latest()->get();

        return view('dashboard.domains.index', compact('domains'));
    }

    protected function ensureAllowed(Request $request): void
    {
        $user = $request->user();
        abort_if(! $user->canUseCustomDomains(), 403, 'Custom domain hanya untuk paket berbayar.');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        if (! $isAdmin) {
            $this->ensureAllowed($request);
        }

        $data = $request->validate([
            'host' => [
                'required', 'string', 'max:255',
                'regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/',
                Rule::unique('domains', 'host'),
            ],
            'scheme' => ['nullable', Rule::in(['http', 'https'])],
            'user_id' => ['nullable', 'exists:users,id'],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'host.unique' => 'Domain ini sudah terdaftar.',
        ]);

        $ownerId = $data['user_id'] ?? $user->id;
        $isSystem = false;

        if ($isAdmin) {
            if ($data['user_id'] ?? false) {
                $targetUser = User::findOrFail($data['user_id']);
                abort_unless($targetUser->canUseCustomDomains() || $targetUser->isAdmin(), 403,
                    'Pengguna tersebut tidak memiliki paket yang mendukung custom domain.');
                $ownerId = $targetUser->id;
            } else {
                // System domain (available to all users)
                $isSystem = true;
                $ownerId = null;
            }
        } else {
            $ownerId = $user->id;
        }

        $host = Str::lower($data['host']);
        $scheme = $data['scheme'] ?? 'https';
        $isPrimary = $isAdmin && $request->boolean('is_primary');

        // If setting as primary, unset other primary domains
        if ($isPrimary) {
            Domain::clearPrimary();
        }

        Domain::create([
            'host' => $host,
            'scheme' => $scheme,
            'user_id' => $ownerId,
            'is_verified' => false, // domain baru selalu butuh verifikasi DNS
            'is_primary' => $isPrimary,
        ]);

        $ownerName = $ownerId ? User::findOrFail($ownerId)->name : 'Semua User';
        $message = "Domain {$host} ditambahkan".($isSystem ? ' sebagai domain sistem' : " untuk akun {$ownerName}").'. Belum terverifikasi — ikuti langkah verifikasi di bawah.';

        return redirect()->route('domains.index')->with('status', $message);
    }

    public function verify(Request $request, Domain $domain)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        if (! $isAdmin) {
            $this->ensureAllowed($request);
            abort_unless($domain->user_id === $user->id, 403);
        }

        if (config('shortlink.auto_verify_domains', false)) {
            $domain->markVerified();

            return back()->with('status', "Domain {$domain->host} terverifikasi (mode otomatis).");
        }

        if (! $domain->verifyWithDns()) {
            throw ValidationException::withMessages([
                'host' => 'TXT record belum ditemukan. Pastikan DNS sudah menyebar (bisa perlu beberapa menit).',
            ]);
        }

        return back()->with('status', "Domain {$domain->host} berhasil diverifikasi!");
    }

    public function destroy(Request $request, Domain $domain)
    {
        $user = $request->user();
        if (! $user->isAdmin()) {
            abort_unless($domain->user_id === $user->id, 403);
        }

        $domain->delete(); // Attached shortlinks fall back to the base domain.

        return redirect()->route('domains.index')->with('status', 'Domain dihapus.');
    }

    public function setPrimary(Request $request, Domain $domain)
    {
        abort_if(! $request->user()->isAdmin(), 403);

        Domain::clearPrimary();
        $domain->update(['is_primary' => true]);

        return back()->with('status', "Domain {$domain->baseUrl()} sekarang menjadi domain utama.");
    }
}
