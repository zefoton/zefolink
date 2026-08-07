<?php

namespace App\Http\Controllers;

use App\Models\Shortlink;
use App\Rules\ShortCodeRule;
use App\Services\ShortcodeGenerator;
use App\Support\IpAnonymizer;
use App\Support\SiteSettings;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PublicShortlinkController extends Controller
{
    public function __construct(
        protected ShortcodeGenerator $codes,
    ) {
    }

    /**
     * Create a shortlink from the public homepage.
     *
     * Anonymous visitors may only set the destination URL and an optional
     * custom code — nothing else. The link auto-expires after the configured
     * TTL (3 months by default). Logged-in users keep the link forever and it
     * appears in their dashboard.
     */
    public function store(Request $request)
    {
        // Light anti-abuse: limit anonymous creation per IP.
        if (! $request->user()) {
            $key = 'anon-shorten:'.$request->ip();
            if (RateLimiter::tooManyAttempts($key, 15)) {
                return back()->withErrors([
                    'original_url' => 'Terlalu banyak percobaan. Coba lagi nanti atau daftar akun gratis.',
                ])->withInput();
            }
            RateLimiter::hit($key, 3600);
        }

        $data = $request->validate([
            'original_url' => ['required', 'url:http,https', 'max:2048'],
            'short_code' => ['nullable', 'string', new ShortCodeRule],
            'cf-turnstile-response' => ['turnstile'],
        ]);

        $code = strtolower(trim($data['short_code'] ?? '')) ?: $this->codes->generate();
        $ttlDays = SiteSettings::anonymousTtlDays();

        try {
            $shortlink = Shortlink::create([
                'user_id' => $request->user()?->id,
                'original_url' => $data['original_url'],
                'short_code' => $code,
                // Logged-in users get no forced expiry; anonymous links expire.
                'expires_at' => $request->user() ? null : now()->addDays($ttlDays),
                'creator_ip' => $request->user() ? null : IpAnonymizer::anonymize($request->ip()),
            ]);
        } catch (UniqueConstraintViolationException) {
            // Two submits raced past validation — ask for another code.
            throw ValidationException::withMessages([
                'short_code' => 'Custom code tersebut baru saja dipakai orang lain. Coba yang lain.',
            ]);
        }

        $shortlink->regenerateQr();

        return redirect()
            ->route('shorten.result', $shortlink);
    }

    /**
     * Realtime availability check for the homepage form (no login required).
     */
    public function check(Request $request)
    {
        return response()->json($this->codes->availability($request->string('code')->toString()));
    }

    /**
     * Show the "your link is ready" page with copy button and QR code.
     */
    public function result(Shortlink $shortlink)
    {
        return view('public.shorten-result', compact('shortlink'));
    }
}
