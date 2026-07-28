<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DomainController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();
        $allowed = $isAdmin || $user->canUseCustomDomains();

        if ($isAdmin) {
            $domains = Domain::with('user')->latest()->get();
        } else {
            $domains = $user->domains()->latest()->get();
        }

        return view('dashboard.domains.index', compact('domains', 'allowed', 'isAdmin'));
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
        ], [
            'host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'host.unique' => 'Domain ini sudah terdaftar.',
        ]);


        $ownerId = $data['user_id'] ?? $user->id;
        if ($isAdmin && $data['user_id'] ?? false) {
            $targetUser = User::findOrFail($data['user_id']);
            abort_unless($targetUser->canUseCustomDomains() || $targetUser->isAdmin(), 403,
                'Pengguna tersebut tidak memiliki paket yang mendukung custom domain.');
            $ownerId = $targetUser->id;
        } elseif (! $isAdmin) {
            $ownerId = $user->id;
        }

        $host = Str::lower($data['host']);
        $scheme = $data['scheme'] ?? 'https';

        DB::transaction(function () use ($host, $scheme, $ownerId) {
            Domain::create([
                'host' => $host,
                'scheme' => $scheme,
                'user_id' => $ownerId,
                'is_verified' => false,
                'verified_at' => null,
            ]);
        });

        $owner = User::findOrFail($ownerId);
        $message = "Domain {$host} ditambahkan untuk akun {$owner->name}.";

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
        $user = $request->user();
        if (! $user->isAdmin()) {
            abort_unless($domain->user_id === $user->id, 403);
        }

        $domain->delete(); // Attached shortlinks fall back to the base domain.

        return redirect()->route('domains.index')->with('status', 'Domain dihapus.');
    }
}
