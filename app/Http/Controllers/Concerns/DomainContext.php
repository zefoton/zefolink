<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use App\Support\SiteSettings;

/**
 * Shared data for the biolink editor and the user domain manager.
 * Both pages render the same "Domain" context, so the queries live here
 * instead of being duplicated across controllers.
 */
trait DomainContext
{
    /**
     * Resolve the domain-related variables both pages need.
     */
    protected function domainContext(User $user): array
    {
        $myDomain = $user->domains()->latest()->first();
        $requests = $user->domainRequests()->with('domain')->latest()->get();
        $pendingRequest = $requests->first(fn (DomainRequest $r) => $r->isPending());

        // Domains that can serve the user's biolink: verified system domains plus
        // the user's own verified domains that target the biolink.
        $biolinkDomains = Domain::where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $user->id))
            ->where('is_verified', true)
            ->orderBy('is_primary', 'desc')
            ->orderBy('host')
            ->get();

        return [
            'biolink' => $user->biolink,
            'biolinkDomains' => $biolinkDomains,
            'myDomain' => $myDomain,
            'requests' => $requests,
            'pendingRequest' => $pendingRequest,
            'mainDomain' => SiteSettings::baseUrl(),
        ];
    }
}
