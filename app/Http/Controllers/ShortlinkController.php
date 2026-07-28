<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShortlinkRequest;
use App\Http\Requests\UpdateShortlinkRequest;
use App\Models\Shortlink;
use App\Services\AnalyticsService;
use App\Services\QRCodeGenerator;
use App\Services\ShortcodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ShortlinkController extends Controller
{
    public function __construct(
        protected ShortcodeGenerator $codes,
        protected QRCodeGenerator $qr,
        protected AnalyticsService $analytics,
    ) {
    }

    public function index(Request $request)
    {
        $query = $request->user()->shortlinks();

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('short_code', 'like', "%{$search}%")
                    ->orWhere('original_url', 'like', "%{$search}%")
                    ->orWhere('custom_name', 'like', "%{$search}%");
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

        $code = $data['short_code'] ?? null;
        if (! $code) {
            $code = $this->codes->generate();
        }

        $shortlink = $request->user()->shortlinks()->create([
            'domain_id' => $this->resolveDomainId($request, $data['domain_id'] ?? null),
            'original_url' => $data['original_url'],
            'short_code' => $code,
            'custom_name' => $data['custom_name'] ?? null,
            'description' => $data['description'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'password' => ! empty($data['password']) ? Hash::make($data['password']) : null,
        ]);

        // Store QR code as an SVG data URI.
        $shortlink->update(['qr_code' => $this->qr->dataUri($shortlink->shortUrl())]);

        return redirect()
            ->route('shortlinks.index')
            ->with('status', 'Shortlink berhasil dibuat: '.$shortlink->shortUrl());
    }

    /**
     * Realtime availability check for custom codes (AJAX).
     */
    public function checkAvailability(Request $request)
    {
        $code = $request->string('code')->toString();

        if (strlen($code) < 3 || ! preg_match('/^[A-Za-z0-9_-]+$/', $code)) {
            return response()->json(['available' => false, 'reason' => 'invalid']);
        }

        if (in_array(strtolower($code), array_map('strtolower', ShortcodeGenerator::reserved()), true)) {
            return response()->json(['available' => false, 'reason' => 'reserved']);
        }

        $available = ! $this->codes->exists($code);

        return response()->json([
            'available' => $available,
            'suggestions' => $available ? [] : $this->codes->suggestions($code),
        ]);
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
        $shortlink->update(['qr_code' => $this->qr->dataUri($shortlink->fresh()->shortUrl())]);

        return redirect()->route('shortlinks.index')->with('status', 'Shortlink diperbarui.');
    }

    /**
     * Verified custom domains available to the current user (empty for plans
     * that cannot use custom domains).
     */
    protected function verifiedDomains(Request $request)
    {
        return $request->user()->canUseCustomDomains()
            ? $request->user()->domains()->where('is_verified', true)->get()
            : collect();
    }

    /**
     * Validate that a chosen domain belongs to the user and is verified.
     */
    protected function resolveDomainId(Request $request, $domainId): ?int
    {
        if (! $domainId || ! $request->user()->canUseCustomDomains()) {
            return null;
        }

        $domain = $request->user()->domains()
            ->where('is_verified', true)
            ->find($domainId);

        return $domain?->id;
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
}
