<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DomainRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = $request->user()->domainRequests()->with('domain')->latest()->paginate(10);

        $counts = [
            'pending' => $request->user()->domainRequests()->where('status', DomainRequest::STATUS_PENDING)->count(),
            'accepted' => $request->user()->domainRequests()->where('status', DomainRequest::STATUS_ACCEPTED)->count(),
            'verified' => $request->user()->domainRequests()->where('status', DomainRequest::STATUS_VERIFIED)->count(),
            'declined' => $request->user()->domainRequests()->where('status', DomainRequest::STATUS_DECLINED)->count(),
        ];

        return view('dashboard.domain-requests.index', compact('requests', 'counts'));
    }

    public function create(Request $request): View
    {
        $hasOwnDomain = Domain::where('user_id', $request->user()->id)->exists();
        $hasPendingRequest = $request->user()->domainRequests()
            ->where('status', DomainRequest::STATUS_PENDING)
            ->exists();

        return view('dashboard.domain-requests.create', [
            'mainDomain' => SiteSettings::baseUrl(),
            'hasOwnDomain' => $hasOwnDomain,
            'hasPendingRequest' => $hasPendingRequest,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Tiap user hanya boleh memiliki 1 custom domain. Ganti domain via admin.
        if (Domain::where('user_id', $request->user()->id)->exists()) {
            throw ValidationException::withMessages([
                'requested_host' => 'Kamu sudah memiliki 1 custom domain. Untuk mengganti domain, hubungi admin lewat halaman kontak.',
            ]);
        }

        if ($request->user()->domainRequests()->where('status', DomainRequest::STATUS_PENDING)->exists()) {
            throw ValidationException::withMessages([
                'requested_host' => 'Kamu masih memiliki request yang sedang diproses admin.',
            ]);
        }

        $request->merge(['requested_host' => Str::lower(trim($request->input('requested_host', '')))]);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'donor_name' => ['required', 'string', 'max:255'],
            'requested_host' => [
                'required', 'string', 'max:255',
                'regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/',
                Rule::unique('domain_requests', 'requested_host'),
                Rule::unique('domains', 'host'),
            ],
            'purpose' => ['nullable', 'string', 'max:1000'],
            'institution' => ['nullable', 'string', 'max:255'],
            'target_type' => ['required', Rule::in(DomainRequest::TARGETS)],
            'tos_agreed' => ['required', 'accepted'],
            'privacy_agreed' => ['required', 'accepted'],
            'donation_confirmed' => ['required', 'accepted'],
            'accept_notifications' => ['nullable', 'boolean'],
        ], [
            'requested_host.regex' => 'Masukkan domain valid tanpa http:// atau path, mis. links.brand.com.',
            'requested_host.unique' => 'Domain ini sudah terdaftar atau sedang dalam proses. Hubungi admin bila perlu.',
            'tos_agreed.accepted' => 'Wajib menyetujui ketentuan penggunaan.',
            'privacy_agreed.accepted' => 'Wajib menyetujui kebijakan privasi.',
            'donation_confirmed.accepted' => 'Wajib mengonfirmasi sudah melakukan donasi.',
            'target_type.in' => 'Pilih salah satu opsi tujuan domain.',
        ]);

        $request->user()->domainRequests()->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'donor_name' => $data['donor_name'],
            'requested_host' => $data['requested_host'],
            'purpose' => $data['purpose'] ?? null,
            'institution' => $data['institution'] ?? null,
            'target_type' => $data['target_type'],
            'status' => DomainRequest::STATUS_PENDING,
            'tos_agreed' => true,
            'privacy_agreed' => true,
            'donation_confirmed' => true,
            'accept_notifications' => $request->boolean('accept_notifications'),
        ]);

        return redirect()->route('domain-requests.index')
            ->with('status', 'Request custom domain dikirim. Admin akan meninjaunya.');
    }

    public function show(Request $request, DomainRequest $domainRequest): View
    {
        abort_unless($domainRequest->user_id === $request->user()->id, 403);

        return view('dashboard.domain-requests.show', [
            'request' => $domainRequest,
            'mainDomain' => SiteSettings::baseUrl(),
            'dnsStatus' => $domainRequest->isAccepted() && $domainRequest->domain
                ? $domainRequest->domain->dnsStatus()
                : null,
        ]);
    }

    /**
     * User performs the DNS verification themselves once the request was
     * accepted AND both the CNAME + TXT records are live in public DNS.
     */
    public function verify(Request $request, DomainRequest $domainRequest): RedirectResponse
    {
        abort_unless($domainRequest->user_id === $request->user()->id, 403);
        abort_unless($domainRequest->isAccepted(), 409, 'Request belum disetujui atau sudah diverifikasi.');

        $domain = $domainRequest->domain;
        abort_unless($domain, 409, 'Domain belum dibuat oleh admin.');

        if (! $domain->verifyWithDns()) {
            return back()->withErrors([
                'host' => 'Domain belum terdeteksi valid di DNS global. Pastikan domain benar-benar mengarah '
                    .'dan sampai ke server BeznLink ('.$domain->cnameTarget().') serta TXT berisi token kepemilikan, '
                    .'lalu coba lagi (propagasi bisa butuh beberapa menit sampai 24 jam). '
                    .'Kalau domain sudah bisa dibuka normal tapi tetap gagal, hubungi support lewat halaman kontak.',
            ]);
        }

        $domainRequest->update(['status' => DomainRequest::STATUS_VERIFIED]);

        return back()->with('status', "Domain {$domain->host} terverifikasi dan siap digunakan!");
    }
}
