<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminDomainRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        if ($status !== '' && ! in_array($status, DomainRequest::STATUSES, true)) {
            $status = '';
        }

        $requests = DomainRequest::with('user', 'domain')->latest();

        if ($status !== '') {
            $requests->where('status', $status);
        }

        $requests = $requests->paginate(15)->withQueryString();

        $counts = [];
        foreach (DomainRequest::STATUSES as $value) {
            $counts[$value] = DomainRequest::where('status', $value)->count();
        }

        // Domain milik user (hasil request yang disetujui) — dikelola di sini,
        // bukan di halaman Domain (yang khusus domain sistem).
        $userDomains = Domain::with('user')
            ->whereNotNull('user_id')
            ->latest()
            ->get();

        // Users yang boleh punya custom domain (plan berbayar, admin, atau yang
        // sudah punya domain dari request) — untuk dropdown pemilik saat edit.
        $users = User::query()
            ->where(function ($query) {
                $query->whereIn('plan', config('shortlink.custom_domain_plans', []))
                    ->orWhere('role', 'admin')
                    ->orWhereHas('domains');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.domain-requests.index', compact('requests', 'counts', 'status', 'userDomains', 'users'));
    }

    public function show(DomainRequest $domainRequest): View
    {
        $domainRequest->load(['user', 'domain']);

        return view('admin.domain-requests.show', [
            'request' => $domainRequest,
            'mainDomain' => SiteSettings::baseUrl(),
        ]);
    }

    public function accept(Request $request, DomainRequest $domainRequest): RedirectResponse
    {
        abort_unless($domainRequest->isPending(), 409, 'Request ini sudah direview.');

        if (Domain::where('user_id', $domainRequest->user_id)->exists()) {
            throw ValidationException::withMessages([
                'host' => 'User ini sudah memiliki 1 domain. Hapus domain lama terlebih dahulu atau tolak request ini.',
            ]);
        }

        $host = strtolower($domainRequest->requested_host);

        try {
            $domain = Domain::create([
                'host' => $host,
                'scheme' => 'https',
                'user_id' => $domainRequest->user_id,
                'is_verified' => false,
                'is_primary' => false,
                'target_type' => $domainRequest->target_type,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'requested_host' => 'Host sudah terdaftar sebagai domain. Periksa daftar domain.',
            ]);
        }

        $domainRequest->update([
            'status' => DomainRequest::STATUS_ACCEPTED,
            'domain_id' => $domain->id,
            'reviewed_at' => now(),
            'mail_subject' => "Domain {$host} disetujui",
            'mail_body' => "Halo {$domainRequest->full_name},\n\n"
                ."Permintaan custom domain kamu untuk {$host} sudah DISETUJUI.\n\n"
                ."Langkah berikutnya: buka menu Req Domain di dashboard kamu untuk melihat panduan verifikasi DNS (CNAME + TXT), lalu verifikasi domain kamu dari halaman tersebut.\n\n"
                ."Terima kasih sudah mendukung proyek ini.",
        ]);

        return redirect()->route('admin.domain-requests.show', $domainRequest)
            ->with('status', "Request {$host} disetujui. Domain dibuat. Email tidak dikirim otomatis — gunakan tombol 'Kirim via Email' di bawah.");
    }

    public function decline(Request $request, DomainRequest $domainRequest): RedirectResponse
    {
        abort_unless($domainRequest->isPending(), 409, 'Request ini sudah direview.');

        $domainRequest->update([
            'status' => DomainRequest::STATUS_DECLINED,
            'reviewed_at' => now(),
            'mail_subject' => 'Update request custom domain',
            'mail_body' => "Halo {$domainRequest->full_name},\n\n"
                ."Mohon maaf, permintaan custom domain kamu untuk {$domainRequest->requested_host} belum dapat disetujui saat ini.\n\n"
                ."Terima kasih sudah menghubungi kami.",
        ]);

        return redirect()->route('admin.domain-requests.show', $domainRequest)
            ->with('status', "Request {$domainRequest->requested_host} ditolak. Email tidak dikirim otomatis — gunakan tombol 'Kirim via Email' di bawah.");
    }

    public function destroy(DomainRequest $domainRequest): RedirectResponse
    {
        $host = $domainRequest->requested_host;
        $domainRequest->delete();

        return redirect()->route('admin.domain-requests')
            ->with('status', "Request {$host} dihapus.");
    }
}
