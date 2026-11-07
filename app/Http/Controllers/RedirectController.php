<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Domain;
use App\Models\Shortlink;
use App\Services\ClickTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RedirectController extends Controller
{
    public function __construct(protected ClickTracker $tracker) {}

    /**
     * Resolve a short code and redirect to the destination.
     */
    public function show(Request $request, string $code)
    {
        $shortlink = $this->resolve($request, $code);

        abort_if(! $shortlink, 404);

        if (! $shortlink->is_active) {
            return response()->view('public.inactive', ['reason' => 'inactive'], 410);
        }

        if ($shortlink->isExpired()) {
            return response()->view('public.inactive', ['reason' => 'expired'], 410);
        }

        // Password gate
        if ($shortlink->isProtected() && ! $this->passwordCleared($request, $shortlink)) {
            return view('public.password', ['shortlink' => $shortlink]);
        }

        $this->registerClick($shortlink, $request);

        $ad = Ad::where('is_active', true)->first();

        if ($ad) {
            $ad->increment('impressions');
            $ad->update(['last_impression_at' => now()]);
        }

        return response()->view('public.splash', ['url' => $shortlink->original_url, 'ad' => $ad]);
    }

    /**
     * Handle a submitted password for a protected link.
     */
    public function unlock(Request $request, string $code)
    {
        $request->validate(['password' => ['required', 'string']]);

        $shortlink = $this->resolve($request, $code);
        abort_if(! $shortlink, 404);

        if (! $shortlink->isProtected() || ! Hash::check($request->input('password'), $shortlink->password)) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        $request->session()->put($this->sessionKey($shortlink), true);

        $this->registerClick($shortlink, $request);

        $ad = Ad::where('is_active', true)->first();

        if ($ad) {
            $ad->increment('impressions');
            $ad->update(['last_impression_at' => now()]);
        }

        return response()->view('public.splash', ['url' => $shortlink->original_url, 'ad' => $ad]);
    }

    /**
     * Resolve a short code, scoped to a system domain when the request host
     * matches a verified domain. Requests on the primary host only match links
     * that are NOT tied to an alternate domain, so codes can be reused per domain.
     */
    protected function resolve(Request $request, string $code): ?Shortlink
    {
        $host = strtolower($request->getHost());
        $domain = Domain::where('host', $host)->where('is_verified', true)->first();

        $query = Shortlink::whereRaw('LOWER(short_code) = ?', [strtolower($code)]);

        if ($domain) {
            $query->where('domain_id', $domain->id);
        } else {
            $query->whereNull('domain_id');
        }

        // Fallback: if nothing matched under the scoped rule (e.g. a link with a
        // domain accessed via the primary host), try a global match so links
        // never 404 unexpectedly on the canonical host.
        return $query->first()
            ?? Shortlink::whereRaw('LOWER(short_code) = ?', [strtolower($code)])->first();
    }

    protected function passwordCleared(Request $request, Shortlink $shortlink): bool
    {
        return (bool) $request->session()->get($this->sessionKey($shortlink), false);
    }

    protected function sessionKey(Shortlink $shortlink): string
    {
        return 'unlocked_shortlink_'.$shortlink->id;
    }

    protected function registerClick(Shortlink $shortlink, Request $request): void
    {
        $this->tracker->record($shortlink->id, 'shortlink', $request);
        $shortlink->increment('click_count');
    }
}
