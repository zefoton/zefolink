<?php

namespace App\Http\Controllers;

use App\Models\Shortlink;
use App\Services\QRCodeGenerator;
use App\Services\ShortcodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class PublicShortlinkController extends Controller
{
    public function __construct(
        protected ShortcodeGenerator $codes,
        protected QRCodeGenerator $qr,
    ) {
    }

    /**
     * Create a shortlink from the public homepage.
     *
     * Anonymous visitors may only set the destination URL and an optional
     * custom code — nothing else. The link auto-expires after the configured
     * TTL (3 months by default). Logged-in users are redirected to the full
     * dashboard creator so they get every feature.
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
            'short_code' => [
                'nullable', 'string', 'min:3', 'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::notIn(ShortcodeGenerator::reserved()),
                Rule::unique('shortlinks', 'short_code'),
            ],
        ], [
            'short_code.regex' => 'Custom code hanya boleh huruf, angka, dash (-) dan underscore (_).',
            'short_code.unique' => 'Custom code tersebut sudah dipakai. Coba yang lain.',
            'short_code.not_in' => 'Custom code tersebut dipesan sistem. Coba yang lain.',
        ]);

        $code = $data['short_code'] ?? $this->codes->generate();
        $ttlDays = (int) config('shortlink.anonymous_ttl_days', 90);

        $shortlink = Shortlink::create([
            'user_id' => $request->user()?->id,
            'original_url' => $data['original_url'],
            'short_code' => $code,
            // Logged-in users get no forced expiry; anonymous links expire.
            'expires_at' => $request->user() ? null : now()->addDays($ttlDays),
            'creator_ip' => $request->user() ? null : $this->anonymizeIp($request->ip()),
        ]);

        $shortlink->update(['qr_code' => $this->qr->dataUri($shortlink->shortUrl())]);

        return redirect()
            ->route('shorten.result', $shortlink)
            ->with('just_created', true);
    }

    /**
     * Show the "your link is ready" page with copy button and QR code.
     */
    public function result(Shortlink $shortlink)
    {
        return view('public.shorten-result', [
            'shortlink' => $shortlink,
            'justCreated' => session('just_created', false),
        ]);
    }

    protected function anonymizeIp(?string $ip): ?string
    {
        if (! $ip) {
            return null;
        }
        if (str_contains($ip, '.')) {
            $parts = explode('.', $ip);
            $parts[count($parts) - 1] = '0';

            return implode('.', $parts);
        }

        return $ip;
    }
}
