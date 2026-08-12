<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\DomainContext;
use App\Models\Biolink;
use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\Shortlink;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * User-facing self-service domain management (v1.4.0).
 *
 * Every user with an accepted/verified custom domain can manage it themselves:
 * - point the bare root at their biolink OR make it redirect to the main web,
 * - delete the domain independently (frees up the 1-domain slot).
 */
class UserDomainController extends Controller
{
    use DomainContext;

    public function index(Request $request): View
    {
        return view('dashboard.domains.my', $this->domainContext($request->user()));
    }

    /**
     * Choose which host serves the biolink (custom_domain on the biolink row).
     */
    public function selectBiolinkDomain(Request $request): RedirectResponse
    {
        $user = $request->user();
        $biolink = $user->biolink;
        abort_if(! $biolink, 403);

        $host = trim((string) $request->input('host'));

        // Empty host = reset back to the default base URL.
        if ($host === '') {
            $biolink->update(['custom_domain' => null]);

            ActivityLogger::log($user, 'biolink.domain', 'Menggunakan domain utama untuk biolink');

            return back()->with('status', 'Biolink kembali memakai domain utama.');
        }

        $domain = Domain::where('host', $host)->first();

        $allowed = $domain && ($domain->isSystem() || $domain->user_id === $user->id);
        abort_unless($allowed, 403, 'Domain tidak tersedia untuk kamu.');

        abort_unless($domain->is_verified, 422, 'Domain belum terverifikasi.');

        // A personal domain can serve the biolink at the bare root only when it
        // targets the biolink; system domains always work.
        abort_if(
            ! $domain->isSystem() && ! $domain->targetsBiolink(),
            422,
            'Domain kamu saat ini mengarah ke domain utama. Ubah target ke "Biolink" di halaman Kelola Domain dulu.'
        );

        $biolink->update(['custom_domain' => $domain->host]);

        ActivityLogger::log($user, 'biolink.domain', "Biolink dipasang di domain {$domain->host}");

        return back()->with('status', "Biolink sekarang diakses via {$domain->baseUrl()}.");
    }

    /**
     * Re-point the user's own domain: biolink (bare root) or redirect (main web).
     */
    public function updateTarget(Request $request, Domain $domain): RedirectResponse
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'target_type' => ['required', Rule::in(Domain::TARGETS)],
        ]);

        $domain->update(['target_type' => $data['target_type']]);

        if ($request->user()->biolink
            && $request->user()->biolink->custom_domain === $domain->host
            && $data['target_type'] !== Domain::TARGET_BIOLINK) {
            // The biolink can no longer live on this domain's bare root unless it
            // targets the biolink — fall back to the base URL to avoid a dead link.
            $request->user()->biolink->update(['custom_domain' => null]);
        }

        ActivityLogger::log($request->user(), 'domain.target', "Target domain {$domain->host} diubah", [
            'host' => $domain->host,
            'target_type' => $data['target_type'],
        ]);

        $label = $data['target_type'] === Domain::TARGET_BIOLINK
            ? 'menampilkan biolink kamu'
            : 'dialihkan ke domain utama';

        return back()->with('status', "Domain {$domain->host} sekarang {$label}.");
    }

    /**
     * Self-service deletion — frees the 1-domain slot so a new request can be made.
     */
    public function destroy(Request $request, Domain $domain): RedirectResponse
    {
        abort_unless($domain->user_id === $request->user()->id, 403);

        $host = $domain->host;

        // Shortlinks attached to this domain fall back to the base domain.
        Shortlink::where('domain_id', $domain->id)->update(['domain_id' => null]);

        // The user's biolink stops referencing this host.
        Biolink::where('user_id', $request->user()->id)
            ->where('custom_domain', $host)
            ->update(['custom_domain' => null]);

        // Cleanup the (single) linked request so the slot is truly free.
        DomainRequest::where('domain_id', $domain->id)->delete();

        $domain->delete();

        ActivityLogger::log($request->user(), 'domain.delete', "Custom domain {$host} dihapus sendiri oleh user", [
            'host' => $host,
        ]);

        return redirect()->route('user-domains.index')->with('status', "Domain {$host} dihapus.");
    }
}