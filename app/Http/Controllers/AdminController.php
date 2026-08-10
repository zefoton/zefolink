<?php

namespace App\Http\Controllers;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\Domain;
use App\Models\Report;
use App\Models\Shortlink;
use App\Models\SiteVisit;
use App\Models\User;
use App\Rules\ShortCodeRule;
use App\Services\AccountEraser;
use App\Services\DatabaseRestoreService;
use App\Services\ShortcodeGenerator;
use App\Support\SiteSettings;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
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
        $topLinks = Shortlink::with('user', 'domain')->orderByDesc('click_count')->limit(8)->get();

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

    /**
     * Sortable columns on the users list. Whitelisted so the `sort` query
     * parameter can never reach the query builder as raw SQL.
     */
    private const USER_SORTS = [
        'newest' => ['created_at', 'desc'],
        'oldest' => ['created_at', 'asc'],
        'most_logins' => ['login_count', 'desc'],
        'least_logins' => ['login_count', 'asc'],
        'recent_login' => ['last_login_at', 'desc'],
        'stale_login' => ['last_login_at', 'asc'],
        'most_links' => ['shortlinks_count', 'desc'],
    ];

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

        $sort = $request->string('sort')->toString();
        [$column, $direction] = self::USER_SORTS[$sort] ?? self::USER_SORTS['newest'];

        // Accounts that never logged in sort last for "recent", first for
        // "stale" — Postgres puts NULLs last on DESC by default, so be explicit.
        if ($column === 'last_login_at') {
            $query->orderByRaw("last_login_at {$direction} NULLS ".($direction === 'desc' ? 'LAST' : 'FIRST'));
        } else {
            $query->orderBy($column, $direction);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users', compact('users', 'sort'));
    }

    /**
     * User activity overview: who signs in the most, who has gone quiet, and
     * who never signed in at all.
     */
    public function userActivity()
    {
        $base = fn () => User::query()->select([
            'id', 'name', 'username', 'email', 'role', 'plan',
            'last_login_at', 'previous_login_at', 'login_count', 'last_login_ip', 'created_at',
        ]);

        $mostActive = $base()->where('login_count', '>', 0)
            ->orderByDesc('login_count')->limit(10)->get();

        $leastActive = $base()->where('login_count', '>', 0)
            ->orderBy('login_count')->limit(10)->get();

        $recent = $base()->whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')->limit(10)->get();

        $dormant = $base()->whereNotNull('last_login_at')
            ->where('last_login_at', '<', now()->subDays(30))
            ->orderBy('last_login_at')->limit(10)->get();

        $neverLoggedIn = $base()->whereNull('last_login_at')
            ->orderByDesc('created_at')->limit(10)->get();

        $stats = [
            'total' => User::count(),
            'active_7d' => User::where('last_login_at', '>=', now()->subDays(7))->count(),
            'active_30d' => User::where('last_login_at', '>=', now()->subDays(30))->count(),
            'dormant' => User::whereNotNull('last_login_at')
                ->where('last_login_at', '<', now()->subDays(30))->count(),
            'never' => User::whereNull('last_login_at')->count(),
            'total_logins' => (int) User::sum('login_count'),
        ];

        return view('admin.user-activity', compact(
            'mostActive', 'leastActive', 'recent', 'dormant', 'neverLoggedIn', 'stats'
        ));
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
            'username' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['username'] = $this->uniqueUsername($data['username']);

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
            'username' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.]+$/', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['username'] = $this->uniqueUsername($data['username'], $user);

        $user->update($data);

        return redirect()->route('admin.users')->with('status', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Sanitize a username and guarantee it is unique on `users`
     * (case-insensitive), mirroring the registration rules. Username is an
     * explicit entity of its own — never derived from the email.
     */
    protected function uniqueUsername(string $username, ?User $ignore = null): string
    {
        $base = strtolower(trim($username));
        $base = preg_replace('/[^a-z0-9_.]/', '', $base) ?: 'user';

        $candidate = $base;
        $suffix = 1;
        while (
            User::whereRaw('LOWER(username) = ?', [$candidate])
                ->when($ignore, fn ($q) => $q->whereKeyNot($ignore->id))
                ->exists()
        ) {
            $candidate = $base.$suffix++;
        }

        return $candidate;
    }

    public function showUser(User $user)
    {
        $user->loadCount('shortlinks');
        $user->load('biolink');
        $shortlinks = $user->shortlinks()->with('domain')->latest()->limit(20)->get();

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
    public function destroyUser(Request $request, User $user, AccountEraser $eraser)
    {
        abort_if($user->id === $request->user()->id, 403, 'Tidak bisa menghapus akun sendiri.');

        $request->validate(['reason' => ['required', 'string', 'max:500']]);

        $email = $user->email;

        // Hapus seluruh jejak akun: biolink + item, shortlink, domain, analitik
        // klik, dan file foto profil. Username langsung bebas dipakai lagi.
        $eraser->erase($user);

        return redirect()->route('admin.users')
            ->with('status', "Akun {$email} dihapus. Alasan: ".$request->input('reason'));
    }

    public function shortlinks(Request $request)
    {
        $query = Shortlink::with('user', 'domain');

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
        // Halaman ini khusus domain sistem (dikelola admin). Domain milik user
        // dikelola lewat /admin/domain-requests (Domain User).
        $domains = Domain::with('user')
            ->whereNull('user_id')
            ->when(
                $request->string('search')->toString(),
                fn ($query, $search) => $query->whereLike('host', "%{$search}%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.domains', [
            'domains' => $domains,
            'cnameTarget' => SiteSettings::cnameTarget(),
            'configuredCnameTarget' => (string) SiteSettings::get('cname_target', ''),
        ]);
    }

    /**
     * "Domain verifikasi" — the CNAME target users must point their custom
     * domain at (shown in the Req Domain guide + used by DNS verification).
     * Stored in the settings table so the admin can edit it from the panel;
     * falls back to SHORTLINK_CNAME_TARGET, then to the base-URL host.
     */
    public function updateCnameTarget(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cname_target' => ['nullable', 'string', 'max:255', 'regex:#^[a-z0-9][a-z0-9.-]*\.[a-z]{2,}$#i'],
        ], [
            'cname_target.regex' => 'Isi hostname polos tanpa skema, mis. origin.bezn.me.',
        ]);

        $value = trim((string) ($data['cname_target'] ?? ''));

        SiteSettings::set('cname_target', $value !== '' ? rtrim(strtolower($value), '/') : '');

        return back()->with('status', 'Domain verifikasi (target CNAME) berhasil disimpan.');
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
            'target_type' => ['nullable', Rule::in(Domain::TARGETS)],
        ], [
            'host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'host.unique' => 'Domain ini sudah terdaftar.',
            'target_type.in' => 'Pilih salah satu opsi tujuan domain.',
        ]);

        $host = Str::lower($data['host']);
        $scheme = $data['scheme'] ?? 'https';
        $ownerId = $data['user_id'] ?? null;
        $isSystem = $ownerId === null;
        $isPrimary = $request->boolean('is_primary');
        $targetType = $data['target_type'] ?? Domain::TARGET_REDIRECT;

        if ($ownerId && Domain::where('user_id', $ownerId)->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'User tersebut sudah memiliki 1 domain. Tiap user maksimal 1 domain — hapus domain lamanya dulu atau gunakan user lain.',
            ]);
        }

        if ($isPrimary) {
            Domain::clearPrimary();
        }

        Domain::create([
            'host' => $host,
            'scheme' => $scheme,
            'user_id' => $ownerId,
            'is_verified' => false, // domain baru selalu butuh verifikasi DNS
            'is_primary' => $isPrimary,
            'target_type' => $targetType,
        ]);

        $message = "Domain {$host} ditambahkan".($isSystem ? ' sebagai domain sistem.' : '.').' Belum terverifikasi — ikuti langkah verifikasi di bawah.';

        return back()->with('status', $message);
    }

    /**
     * Edit a domain in full: host, scheme, owner, primary flag and the
     * target_type (biolink vs redirect to the main domain) for user domains.
     */
    public function updateDomain(Request $request, Domain $domain)
    {
        $data = $request->validate([
            'host' => [
                'required', 'string', 'max:255',
                'regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/',
                Rule::unique('domains', 'host')->ignore($domain->id),
            ],
            'scheme' => ['nullable', Rule::in(['http', 'https'])],
            'user_id' => ['nullable', 'exists:users,id'],
            'is_primary' => ['nullable', 'boolean'],
            'target_type' => ['nullable', Rule::in(Domain::TARGETS)],
        ], [
            'host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'host.unique' => 'Domain ini sudah terdaftar.',
            'target_type.in' => 'Pilih salah satu opsi tujuan domain.',
        ]);

        $host = Str::lower($data['host']);
        $ownerId = $data['user_id'] ?? null;
        $isPrimary = $request->boolean('is_primary');
        $targetType = $data['target_type'] ?? $domain->target_type ?? Domain::TARGET_REDIRECT;

        if ($ownerId && Domain::where('user_id', $ownerId)->where('id', '!=', $domain->id)->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'User tersebut sudah memiliki 1 domain. Tiap user maksimal 1 domain — hapus domain lamanya dulu atau gunakan user lain.',
            ]);
        }

        if ($isPrimary) {
            Domain::clearPrimary();
        }

        $domain->update([
            'host' => $host,
            'scheme' => $data['scheme'] ?? $domain->scheme,
            'user_id' => $ownerId,
            'is_primary' => $isPrimary,
            'target_type' => $targetType,
        ]);

        return back()->with('status', "Domain {$host} diperbarui.");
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
        $type = $request->string('type')->toString();
        if ($type !== '' && ! in_array($type, Report::TYPES, true)) {
            $type = '';
        }

        $query = Report::with('user')->latest();

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(20)->withQueryString();

        $counts = [
            'open' => Report::where('status', 'open')->count(),
            'reviewing' => Report::where('status', 'reviewing')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
        ];

        $typeCounts = [
            'abuse' => Report::where('type', 'abuse')->count(),
            'bug' => Report::where('type', 'bug')->count(),
        ];

        return view('admin.reports', compact('reports', 'counts', 'typeCounts', 'type'));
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
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_tagline' => ['nullable', 'string', 'max:255'],
            'base_url' => ['required', 'url:http,https', 'max:255'],
        ]);

        SiteSettings::set('app_name', trim($data['app_name']));
        SiteSettings::set('app_tagline', trim($data['app_tagline'] ?? ''));
        SiteSettings::set('base_url', rtrim($data['base_url'], '/'));

        return back()->with('status', 'Pengaturan berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Site analytics (visitor tracking, Google-Analytics-like)
    |--------------------------------------------------------------------------
    */

    /**
     * Admin dashboard of anonymized site-wide visitor analytics.
     * Every page hit is recorded by the TrackSiteVisit middleware into the
     * site_visits table (IP anonymized, user-agent parsed, bots skipped).
     */
    public function analytics()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $weekStart = $today->copy()->startOfWeek();
        $lastWeekStart = $weekStart->copy()->subWeek();

        $todayVisits = SiteVisit::where('created_at', '>=', $today)->count();
        $yesterdayVisits = SiteVisit::where('created_at', '>=', $yesterday)->count();
        $weekVisits = SiteVisit::where('created_at', '>=', $weekStart)->count();
        $lastWeekVisits = SiteVisit::where('created_at', '>=', $lastWeekStart)->count();

        $todayRegs = User::where('created_at', '>=', $today)->count();
        $yesterdayRegs = User::where('created_at', '>=', $yesterday)->count();
        $weekRegs = User::where('created_at', '>=', $weekStart)->count();
        $lastWeekRegs = User::where('created_at', '>=', $lastWeekStart)->count();

        $visitsTrend = $this->dailyTotals('site_visits', 30);
        $regsTrend = $this->dailyTotals('users', 30);

        $devices = SiteVisit::query()
            ->selectRaw('COALESCE(NULLIF(device_type, \'\'), \'unknown\') as label, count(*) as total')
            ->groupBy('label')
            ->orderByDesc('total')
            ->pluck('total', 'label')
            ->toArray();

        $browsers = SiteVisit::query()
            ->selectRaw('COALESCE(NULLIF(browser_name, \'\'), \'Unknown\') as label, count(*) as total')
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(8)
            ->pluck('total', 'label')
            ->toArray();

        $topPages = SiteVisit::query()
            ->selectRaw('path, count(*) as total')
            ->groupBy('path')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topReferrers = SiteVisit::query()
            ->selectRaw('COALESCE(NULLIF(referrer_domain, \'\'), \'(direct)\') as label, count(*) as total')
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'label')
            ->toArray();

        $hourly = SiteVisit::query()
            ->selectRaw('EXTRACT(HOUR FROM created_at)::int as hr, count(*) as total')
            ->groupBy('hr')
            ->orderBy('hr')
            ->pluck('total', 'hr')
            ->toArray();

        $summary = [
            'visits' => ['total' => SiteVisit::count(), 'today' => $todayVisits, 'week' => $weekVisits],
            'registrations' => ['total' => User::count(), 'today' => $todayRegs, 'week' => $weekRegs],
            'stats' => [
                'users' => User::count(),
                'shortlinks' => Shortlink::count(),
                'biolinks' => Biolink::count(),
                'clicks' => Click::count(),
            ],
        ];

        $comparisons = [
            'visits_today' => $this->pctChange($todayVisits, $yesterdayVisits),
            'visits_week' => $this->pctChange($weekVisits, $lastWeekVisits),
            'regs_today' => $this->pctChange($todayRegs, $yesterdayRegs),
            'regs_week' => $this->pctChange($weekRegs, $lastWeekRegs),
        ];

        return view('admin.analytics', compact(
            'summary', 'comparisons', 'visitsTrend', 'regsTrend',
            'devices', 'browsers', 'topPages', 'topReferrers', 'hourly'
        ));
    }

    /**
     * Daily visit/registration counts for the last $days days, as chart-ready
     * label/data arrays (labels = YYYY-MM-DD, data = 0 when no record).
     */
    protected function dailyTotals(string $table, int $days): array
    {
        $start = Carbon::today()->subDays($days - 1)->startOfDay();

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

    protected function pctChange(int $current, int $previous): array
    {
        if ($previous <= 0) {
            return ['pct' => $current > 0 ? 100.0 : 0.0, 'dir' => $current > 0 ? 'up' : 'flat'];
        }

        $pct = round(($current - $previous) / $previous * 100, 1);

        return ['pct' => abs($pct), 'dir' => $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat')];
    }

    /*
    |--------------------------------------------------------------------------
    | Developer documentation (multi-page, source: docs-dev/README.md)
    |--------------------------------------------------------------------------
    */

    public const DEV_DOCS = [
        'arsitektur' => ['title' => 'Arsitektur & Alur Aplikasi', 'desc' => 'Stack, struktur direktori, dan alur request.'],
        'struktur' => ['title' => 'Struktur Kode & Teknologi', 'desc' => 'Tree view lengkap, stack per lapisan, dan skema database.'],
        'aktivitas' => ['title' => 'Aktivitas Pengguna & Login', 'desc' => 'Pelacakan login, status aktif/dorman, dan privasi IP.'],
        'setup' => ['title' => 'Setup Lokal', 'desc' => 'Menjalankan BeznLink di mesin pengembangan.'],
        'env' => ['title' => 'Environment Variables', 'desc' => 'Daftar variabel penting .env / .env.docker.'],
        'rate-limit' => ['title' => 'Rate Limit', 'desc' => 'Perlindungan throttle pada endpoint publik.'],
        'turnstile' => ['title' => 'Cloudflare Turnstile', 'desc' => 'Captcha tanpa geser, fail-closed.'],
        'admin' => ['title' => 'Akun Admin & Gerbang Setup', 'desc' => 'AdminSeeder, username ≠ email, dan halaman 503.'],
        'smtp' => ['title' => 'Email & Notifikasi', 'desc' => 'Konfigurasi SMTP dan pengiriman email.'],
        'domain' => ['title' => 'Base URL & Custom Domain', 'desc' => 'Cara kerja domain sistem dan custom domain.'],
        'backup' => ['title' => 'Database, Backup & Restore', 'desc' => 'PostgreSQL, skrip cadangan, dan pemulihan.'],
        'deploy' => ['title' => 'Deploy: start.sh & Docker', 'desc' => 'Menjalankan produksi di VPS.'],
        'publik' => ['title' => 'Mode Publik (PORT=80, Cloudflare, Reverse Proxy)', 'desc' => 'Menembus port 80/443 dan di belakang proxy.'],
        'pindah-server' => ['title' => 'Pindah Server (Migrasi)', 'desc' => 'Memindahkan seluruh data ke server baru.'],
        'testing' => ['title' => 'Testing', 'desc' => 'Menjalankan suite pengujian.'],
        'troubleshooting' => ['title' => 'Troubleshooting', 'desc' => 'Masalah umum dan solusinya.'],
    ];

    public function developerDocs()
    {
        return view('admin.docs.index', ['pages' => static::DEV_DOCS]);
    }

    public function developerDocsShow(string $page)
    {
        if (! array_key_exists($page, static::DEV_DOCS)) {
            abort(404);
        }

        return view('admin.docs.show', ['page' => $page, 'meta' => static::DEV_DOCS[$page]]);
    }

    /*
    |--------------------------------------------------------------------------
    | Backup manager (list / create / download / restore / delete)
    |--------------------------------------------------------------------------
    */

    protected function backupDir(): string
    {
        $dir = storage_path('app/backups');

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    protected function humanSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }

    public function backups()
    {
        $files = collect(glob($this->backupDir().'/*.dump') + glob($this->backupDir().'/*.dump.gz'))
            ->filter(fn ($p) => is_file($p))
            ->map(fn ($p) => [
                'name' => basename($p),
                'size' => filesize($p),
                'size_h' => $this->humanSize(filesize($p)),
                'mtime' => Carbon::createFromTimestamp(filemtime($p)),
                'gzipped' => str_ends_with($p, '.gz'),
            ])
            ->sortByDesc('mtime')
            ->values();

        return view('admin.backups', compact('files'));
    }

    /**
     * Create an on-disk custom-format dump (gzipped) in storage/app/backups,
     * which also appears in the /backups volume mirror used by ./backup.sh.
     */
    public function createBackup(): RedirectResponse
    {
        $cfg = config('database.connections.pgsql');
        $stamp = date('Ymd-His');
        $out = $this->backupDir().'/beznlink-'.$stamp.'.dump';

        $dump = new Process([
            'pg_dump', '--format=custom', '--no-owner', '--no-privileges',
            '-h', $cfg['host'], '-U', $cfg['username'], '-f', $out, $cfg['database'],
        ], null, array_merge($_ENV, ['PGPASSWORD' => $cfg['password']]), null, 300);
        $dump->run();

        if (! $dump->isSuccessful()) {
            @unlink($out);

            return back()->with('error', 'Backup gagal: '.Str::limit($dump->getErrorOutput(), 300));
        }

        $gz = new Process(['gzip', '-f', $out], null, null, null, 120);
        $gz->run();

        return back()->with('status', 'Backup dibuat: beznlink-'.$stamp.'.dump.gz');
    }

    public function downloadBackupFile(string $file)
    {
        $path = $this->resolveBackupPath($file);

        if ($path === null) {
            abort(404);
        }

        return response()->download($path);
    }

    public function deleteBackup(string $file): RedirectResponse
    {
        $path = $this->resolveBackupPath($file);

        if ($path === null || ! unlink($path)) {
            return back()->with('error', 'Gagal menghapus backup.');
        }

        return back()->with('status', 'Backup dihapus.');
    }

    /**
     * Restore the database from a stored dump. A safety dump is created
     * beforehand so the restore is reversible. Requires the admin to type the
     * exact filename to confirm.
     */
    public function restoreBackup(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'string', 'max:255'],
            'confirm' => ['required', 'string', 'max:255'],
        ]);

        $file = $request->string('file')->toString();
        $confirm = $request->string('confirm')->toString();

        if ($confirm !== $file) {
            throw ValidationException::withMessages([
                'confirm' => 'Ketik nama file persis untuk mengonfirmasi restore.',
            ]);
        }

        $path = $this->resolveBackupPath($file);

        if ($path === null) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        $error = (new DatabaseRestoreService)->restore($path);

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('status', 'Database dipulihkan dari '.$file.'. Backup pengaman tersimpan sebelum restore.');
    }

    /**
     * Upload a backup from the admin panel. The web upload is restricted to
     * .gz files (the format the panel produces); anything else must be
     * restored via the CLI command `beznlink:restore` which accepts any file
     * name as long as it is a genuine custom-format dump.
     */
    public function uploadBackup(Request $request): RedirectResponse
    {
        $request->validate([
            'backup' => ['required', 'file', 'max:40960'], // 40 MB
        ]);

        $file = $request->file('backup');
        $original = $file->getClientOriginalName();

        if (! str_ends_with(strtolower($original), '.gz')) {
            throw ValidationException::withMessages([
                'backup' => 'Di panel web hanya boleh format .gz (sesuai file yang diunduh). Untuk format lain gunakan CLI: php artisan beznlink:restore <file>.',
            ]);
        }

        if (! (new DatabaseRestoreService)->isValidDump($file->getRealPath())) {
            return back()->with('error', 'File bukan dump database BeznLink yang valid (format custom pg_dump).');
        }

        $name = preg_replace('/[^A-Za-z0-9._-]+/', '-', basename($original))
            ?: 'beznlink-'.date('Ymd-His').'.dump.gz';

        $file->move($this->backupDir(), $name);

        return back()->with('status', 'Backup '.$name.' berhasil diunggah — pulihkan lewat tombol Pulihkan.');
    }

    /**
     * Resolve a filename to a real path inside the backups dir, guarding
     * against directory traversal.
     */
    protected function resolveBackupPath(string $file): ?string
    {
        $dir = $this->backupDir();
        $path = realpath($dir.'/'.basename($file));

        if ($path === false || ! str_starts_with($path, realpath($dir).DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $path;
    }
}
