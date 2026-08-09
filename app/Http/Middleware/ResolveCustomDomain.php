<?php

namespace App\Http\Middleware;

use App\Http\Controllers\BiolinkPageController;
use App\Models\Domain;
use App\Support\SiteSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keep the canonical (primary) site on its own domain. When a public marketing
 * page is requested on any other host — a verified custom domain, an
 * unverified one, or an unknown host — the visitor is never served the site:
 *
 *   - verified user domain targeting a biolink at the bare root → render biolink
 *   - everything else → redirect to the primary/base domain
 *
 * This stops custom domains from "owning" the platform and rejects hosts that
 * only did a CNAME without completing DNS verification.
 */
class ResolveCustomDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $this->bareHost($request->getHost());
        $base = $this->bareHost(SiteSettings::baseHost());

        if ($host === $base) {
            return $next($request);
        }

        $domain = Domain::where('host', $host)->first();

        if ($domain?->is_verified && $domain->user_id && $domain->targetsBiolink() && $this->isRoot($request)) {
            $user = $domain->user;

            if ($user && $user->biolink) {
                return response(app(BiolinkPageController::class)->show($request, $user->username));
            }
        }

        return redirect()->away(SiteSettings::baseUrl(), 302);
    }

    protected function isRoot(Request $request): bool
    {
        $path = trim($request->path(), '/');

        return $path === '';
    }

    protected function bareHost(string $host): string
    {
        return strtolower((string) preg_replace('/:\d+$/', '', $host));
    }
}
