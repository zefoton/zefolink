<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShortlinkRequest;
use App\Http\Requests\UpdateShortlinkRequest;
use App\Models\Domain;
use App\Models\Shortlink;
use App\Services\AnalyticsExportService;
use App\Services\AnalyticsService;
use App\Services\ShortcodeGenerator;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ShortlinkController extends Controller
{
    public function __construct(
        protected ShortcodeGenerator $codes,
        protected AnalyticsService $analytics,
    ) {}

    public function index(Request $request)
    {
        $query = $request->user()->shortlinks()->with('domain');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('short_code', "%{$search}%")
                    ->orWhereLike('original_url', "%{$search}%")
                    ->orWhereLike('custom_name', "%{$search}%");
            });
        }

        $query = match ($request->string('sort')->toString()) {
            'oldest' => $query->oldest(),
            'most' => $query->orderByDesc('click_count'),
            'least' => $query->orderBy('click_count'),
            default => $query->latest(),
        };

        $shortlinks = $query->paginate(10)->withQueryString();

        return view('dashboard.shortlinks.index', compact('shortlinks'));
    }

    public function create(Request $request)
    {
        return view('dashboard.shortlinks.create', [
            'domains' => $this->verifiedDomains($request),
        ]);
    }

    public function store(StoreShortlinkRequest $request)
    {
        $data = $request->validated();

        $code = strtolower(trim($data['short_code'] ?? '')) ?: $this->codes->generate();

        try {
            $shortlink = $request->user()->shortlinks()->create([
                'domain_id' => $this->resolveDomainId($request, $data['domain_id'] ?? null),
                'original_url' => $data['original_url'],
                'short_code' => $code,
                'custom_name' => $data['custom_name'] ?? null,
                'description' => $data['description'] ?? null,
                'expires_at' => $data['expires_at'] ?? null,
                'password' => ! empty($data['password']) ? Hash::make($data['password']) : null,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'short_code' => 'Custom code tersebut baru saja dipakai orang lain. Coba yang lain.',
            ]);
        }

        // Store QR code as an SVG data URI.
        $shortlink->regenerateQr();

        return redirect()
            ->route('shortlinks.index')
            ->with('status', 'Shortlink berhasil dibuat: '.$shortlink->shortUrl());
    }

    /**
     * Realtime availability check for custom codes (AJAX).
     */
    public function checkAvailability(Request $request)
    {
        return response()->json($this->codes->availability($request->string('code')->toString()));
    }

    public function edit(Request $request, Shortlink $shortlink)
    {
        $this->authorize('update', $shortlink);

        return view('dashboard.shortlinks.edit', [
            'shortlink' => $shortlink,
            'domains' => $this->verifiedDomains($request),
        ]);
    }

    public function update(UpdateShortlinkRequest $request, Shortlink $shortlink)
    {
        $this->authorize('update', $shortlink);

        $data = $request->validated();
        $update = [
            'domain_id' => $this->resolveDomainId($request, $data['domain_id'] ?? null),
            'original_url' => $data['original_url'],
            'custom_name' => $data['custom_name'] ?? null,
            'description' => $data['description'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $update['password'] = Hash::make($data['password']);
        } elseif ($request->boolean('remove_password')) {
            $update['password'] = null;
        }

        $shortlink->update($update);

        // The base URL may have changed with the domain — refresh the QR code.
        $shortlink->regenerateQr();

        return redirect()->route('shortlinks.index')->with('status', 'Shortlink diperbarui.');
    }

    /**
     * Verified domains the current user may choose from when building a link:
     * every verified system domain (configured by the admin) plus their own
     * verified custom domains (paid plan, or an approved domain request).
     */
    protected function verifiedDomains(Request $request)
    {
        return Domain::query()
            ->where('is_verified', true)
            ->where(function ($query) use ($request) {
                $query->whereNull('user_id'); // system domains — available to everyone
                if ($this->userMayUseOwnDomains($request->user())) {
                    $query->orWhere('user_id', $request->user()->id);
                }
            })
            ->orderByDesc('is_primary')
            ->orderBy('host')
            ->get();
    }

    /**
     * Validate that a chosen domain is verified and either a system domain or
     * one owned by the current user.
     */
    protected function resolveDomainId(Request $request, $domainId): ?string
    {
        if (! $domainId || ! $request->user()) {
            return null;
        }

        $domain = Domain::query()
            ->where('id', $domainId)
            ->where('is_verified', true)
            ->where(function ($query) use ($request) {
                $query->whereNull('user_id');
                if ($this->userMayUseOwnDomains($request->user())) {
                    $query->orWhere('user_id', $request->user()->id);
                }
            })
            ->first();

        return $domain?->id;
    }

    /**
     * A user may attach their own domains when the plan allows it, or when an
     * approved (accepted/verified) domain request already exists.
     */
    protected function userMayUseOwnDomains(\App\Models\User $user): bool
    {
        if ($user->canUseCustomDomains()) {
            return true;
        }

        return $user->domainRequests()
            ->whereIn('status', [\App\Models\DomainRequest::STATUS_ACCEPTED, \App\Models\DomainRequest::STATUS_VERIFIED])
            ->exists();
    }

    public function destroy(Shortlink $shortlink)
    {
        $this->authorize('delete', $shortlink);
        $shortlink->delete();

        return redirect()->route('shortlinks.index')->with('status', 'Shortlink dihapus.');
    }

    public function analytics(Shortlink $shortlink)
    {
        $this->authorize('view', $shortlink);

        $ids = [$shortlink->id];
        $data = [
            'summary' => $this->analytics->summary($ids),
            'trend' => $this->analytics->trend($ids, 14),
            'devices' => $this->analytics->breakdown($ids, 'device_type'),
            'browsers' => $this->analytics->breakdown($ids, 'browser_name'),
            'os' => $this->analytics->breakdown($ids, 'os_name'),
            'countries' => $this->analytics->breakdown($ids, 'country_name'),
            'referrers' => $this->analytics->breakdown($ids, 'referrer_domain'),
        ];

        return view('dashboard.shortlinks.analytics', compact('shortlink', 'data'));
    }

    /**
     * Export a single shortlink's analytics as CSV or PDF.
     */
    public function export(Request $request, Shortlink $shortlink, AnalyticsExportService $exporter)
    {
        $this->authorize('view', $shortlink);

        $sections = $exporter->sections([$shortlink->id], 'shortlink');

        return $exporter->respond($request, 'analytics-'.$shortlink->short_code, $sections, 'Analytics Shortlink /'.$shortlink->short_code);
    }
}
