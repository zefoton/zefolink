<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\Domain;
use App\Models\Report;
use App\Models\Shortlink;
use App\Models\User;
use App\Rules\ShortCodeRule;
use App\Services\ShortcodeGenerator;
use App\Support\SiteSettings;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Process\Process;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'shortlinks' => Shortlink::count(),
            'biolinks' => Biolink::count(),
            'clicks' => Click::count(),
            'clicks_today' => Click::where('created_at', '>=', today())->count(),
        ];

        $recentUsers = User::latest()->limit(8)->get();
        $topLinks = Shortlink::with('user')->orderByDesc('click_count')->limit(8)->get();

        return view('admin.index', compact('stats', 'recentUsers', 'topLinks'));
    }

    /**
     * Stream a fresh PostgreSQL custom-format dump as a download. Uses the
     * pg_dump binary shipped inside the app container (postgresql-client).
     */
    public function downloadBackup(): BinaryFileResponse|StreamedResponse
    {
        $cfg = config('database.connections.pgsql');

        $command = [
            'pg_dump',
            '--format=custom',
            '--no-owner',
            '--no-acl',
            "--host={$cfg['host']}",
            "--port={$cfg['port']}",
            "--username={$cfg['username']}",
            "--dbname={$cfg['database']}",
        ];

        $process = new Process($command);
        $process->setTimeout(300);
        $process->setEnv(['PGPASSWORD' => (string) $cfg['password']]);

        $filename = 'beznlink-'.now()->format('Ymd-His').'.dump';

        try {
            $process->mustRun();
        } catch (\Throwable $e) {
            report($e);
            abort(500, 'Gagal membuat backup database.');
        }

        $content = $process->getOutput();

        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filename, ['Content-Type' => 'application/octet-stream']);
    }

    public function users(Request $request)
    {
        $query = User::withCount('shortlinks');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('name', "%{$search}%")
                    ->orWhereLike('email', "%{$search}%")
                    ->orWhereLike('username', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users-form', ['user' => null]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['nullable', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['username'] = $this->uniqueUsername($data['username'] ?? explode('@', $data['email'])[0]);

        User::create($data);

        return redirect()->route('admin.users')->with('status', 'Pengguna baru berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users-form', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'username' => ['nullable', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.]+$/', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['username'] = $this->uniqueUsername($data['username'] ?? explode('@', $data['email'])[0], $user);

        $user->update($data);

        return redirect()->route('admin.users')->with('status', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Sanitize a username and guarantee it is unique (append a suffix when the
     * preferred one is already taken).
     */
    protected function uniqueUsername(string $username, ?User $ignore = null): string
    {
        $base = strtolower(trim($username));
        $base = preg_replace('/[^a-z0-9_.]/', '', $base) ?: 'user';

        $candidate = $base;
        $suffix = 1;
        while (User::where('username', $candidate)->when($ignore, fn ($q) => $q->whereKeyNot($ignore->id))->exists()) {
            $candidate = $base.$suffix++;
        }

        return $candidate;
    }

    public function showUser(User $user)
    {
        $user->loadCount('shortlinks');
        $user->load('biolink');
        $shortlinks = $user->shortlinks()->latest()->limit(20)->get();

        return view('admin.user-show', compact('user', 'shortlinks'));
    }

    /**
     * Toggle a user's role between user and admin.
     */
    public function toggleRole(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa mengubah role sendiri.');

        $user->update(['role' => $user->isAdmin() ? 'user' : 'admin']);

        return back()->with('status', "Role {$user->email} diubah menjadi {$user->role}.");
    }

    /**
     * Delete a user account (for violating the terms of service).
     */
    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri.');

        $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $email = $user->email;
        // Cascades to shortlinks & biolink via FK constraints.
        $user->delete();

        return redirect()->route('admin.users')
            ->with('status', "Akun {$email} dihapus. Alasan: ".$request->input('reason'));
    }

    public function shortlinks(Request $request)
    {
        $query = Shortlink::with('user');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('short_code', "%{$search}%")
                    ->orWhereLike('original_url', "%{$search}%");
            });
        }

        $shortlinks = $query->latest()->paginate(20)->withQueryString();

        return view('admin.shortlinks', compact('shortlinks'));
    }

    public function destroyShortlink(Shortlink $shortlink)
    {
        $shortlink->delete();

        return back()->with('status', 'Shortlink dihapus oleh admin.');
    }

    public function createShortlink()
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.shortlinks-form', ['shortlink' => null, 'users' => $users]);
    }

    public function storeShortlink(Request $request)
    {
        $data = $this->validateShortlink($request, null);
        $data['short_code'] = strtolower(trim($data['short_code'] ?? ''))
            ?: app(ShortcodeGenerator::class)->generate();

        try {
            $shortlink = Shortlink::create([
                'user_id' => $data['user_id'] ?? null,
                'original_url' => $data['original_url'],
                'short_code' => $data['short_code'],
                'custom_name' => $data['custom_name'] ?? null,
                'description' => $data['description'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
                'is_active' => $request->boolean('is_active', true),
                'password' => ! empty($data['password']) ? Hash::make($data['password']) : null,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'short_code' => 'Custom code tersebut baru saja dipakai. Coba yang lain.',
            ]);
        }

        $shortlink->regenerateQr();

        return redirect()->route('admin.shortlinks')->with('status', 'Shortlink dibuat: '.$shortlink->shortUrl());
    }

    public function editShortlink(Shortlink $shortlink)
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.shortlinks-form', ['shortlink' => $shortlink, 'users' => $users]);
    }

    public function updateShortlink(Request $request, Shortlink $shortlink)
    {
        $data = $this->validateShortlink($request, $shortlink);
        $data['short_code'] = strtolower($data['short_code']);

        $update = [
            'user_id' => $data['user_id'] ?? null,
            'original_url' => $data['original_url'],
            'short_code' => $data['short_code'],
            'custom_name' => $data['custom_name'] ?? null,
            'description' => $data['description'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $update['password'] = Hash::make($data['password']);
        }

        try {
            $shortlink->update($update);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'short_code' => 'Custom code tersebut baru saja dipakai. Coba yang lain.',
            ]);
        }

        // The code or domain may have changed — refresh the QR code.
        $shortlink->regenerateQr();

        return redirect()->route('admin.shortlinks')->with('status', 'Shortlink diperbarui.');
    }

    protected function validateShortlink(Request $request, ?Shortlink $shortlink): array
    {
        $rules = [
            'user_id' => ['nullable', 'exists:users,id'],
            'original_url' => ['required', 'url:http,https', 'max:2048'],
            'short_code' => [
                $shortlink ? 'required' : 'nullable',
                'string',
                new ShortCodeRule($shortlink),
            ],
            'custom_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:3', 'max:100'],
        ];

        if ($shortlink === null) {
            $rules['expires_at'][] = 'after:now';
        }

        return $request->validate($rules);
    }

    /*
    |--------------------------------------------------------------------------
    | Domains (system + custom) — the admin panel is the source of truth for
    | which domain the platform uses to build short links.
    |--------------------------------------------------------------------------
    */

    public function domains(Request $request)
    {
        $domains = Domain::with('user')
            ->when(
                $request->string('search')->toString(),
                fn ($query, $search) => $query->whereLike('host', "%{$search}%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Users that may own a custom domain (paid plan or admins).
        $users = User::query()
            ->where(function ($query) {
                $query->whereIn('plan', config('shortlink.custom_domain_plans', []))
                    ->orWhere('role', 'admin');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.domains', compact('domains', 'users'));
    }

    public function storeDomain(Request $request)
    {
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

        $host = Str::lower($data['host']);
        $scheme = $data['scheme'] ?? 'https';
        $ownerId = $data['user_id'] ?? null;
        $isSystem = $ownerId === null;
        $isPrimary = $request->boolean('is_primary');

        if ($isPrimary) {
            Domain::clearPrimary();
        }

        Domain::create([
            'host' => $host,
            'scheme' => $scheme,
            'user_id' => $ownerId,
            'is_verified' => $isSystem, // System domains are auto-verified
            'is_primary' => $isPrimary,
        ]);

        $message = "Domain {$host} ditambahkan".($isSystem ? ' sebagai domain sistem.' : '.');

        return back()->with('status', $message);
    }

    public function setPrimaryDomain(Domain $domain)
    {
        Domain::clearPrimary();
        $domain->update(['is_primary' => true]);

        return back()->with('status', "Domain {$domain->baseUrl()} sekarang menjadi domain utama.");
    }

    public function verifyDomain(Request $request, Domain $domain)
    {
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

    /**
     * Manually flip the verification flag (e.g. when a user proves ownership
     * through support, or DNS check is unavailable in the environment).
     */
    public function toggleVerifyDomain(Domain $domain)
    {
        $verified = ! $domain->is_verified;

        $domain->update([
            'is_verified' => $verified,
            'verified_at' => $verified ? now() : null,
        ]);

        return back()->with('status', "Domain {$domain->host} ditandai ".($verified ? 'terverifikasi' : 'belum terverifikasi').'.');
    }

    public function destroyDomain(Domain $domain)
    {
        $domain->delete(); // Attached shortlinks fall back to the base domain.

        return back()->with('status', 'Domain dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Reports (moderation of public abuse reports)
    |--------------------------------------------------------------------------
    */

    public function reports(Request $request)
    {
        $query = Report::with('user')->latest();

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(20)->withQueryString();

        $counts = [
            'open' => Report::where('status', 'open')->count(),
            'reviewing' => Report::where('status', 'reviewing')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
        ];

        return view('admin.reports', compact('reports', 'counts'));
    }

    public function updateReport(Request $request, Report $report)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['open', 'reviewing', 'resolved'])],
        ]);

        $report->update($data);

        return back()->with('status', "Status laporan #{$report->id} diubah menjadi {$report->status}.");
    }

    public function destroyReport(Report $report)
    {
        $report->delete();

        return back()->with('status', 'Laporan dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | App-wide settings — everything brand/domain related is editable here.
    |--------------------------------------------------------------------------
    */

    public function settings()
    {
        return view('admin.settings', [
            'baseUrl' => SiteSettings::baseUrl(),
            'configuredBaseUrl' => (string) SiteSettings::get('base_url', config('shortlink.base_url')),
            'appName' => SiteSettings::name(),
            'appTagline' => SiteSettings::tagline(),
            'anonymousTtlDays' => SiteSettings::anonymousTtlDays(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_tagline' => ['nullable', 'string', 'max:255'],
            'base_url' => ['required', 'url', 'max:255'],
            'anonymous_ttl_days' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        SiteSettings::set('app_name', trim($data['app_name']));
        SiteSettings::set('app_tagline', trim($data['app_tagline'] ?? ''));
        SiteSettings::set('base_url', rtrim($data['base_url'], '/'));
        SiteSettings::set('anonymous_ttl_days', (int) $data['anonymous_ttl_days']);

        return back()->with('status', 'Pengaturan berhasil disimpan.');
    }
}
