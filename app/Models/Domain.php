<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Domain extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'host',
        'scheme',
        'is_verified',
        'is_primary',
        'target_type',
        'verification_token',
        'verified_at',
    ];

    /**
     * What the bare domain (root path) does for user-owned custom domains.
     */
    public const TARGET_BIOLINK = 'biolink';
    public const TARGET_REDIRECT = 'redirect';

    public const TARGETS = [
        self::TARGET_BIOLINK,
        self::TARGET_REDIRECT,
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Domain $domain) {
            $domain->verification_token ??= 'beznlink-verify-'.Str::lower(Str::random(40));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shortlinks(): HasMany
    {
        return $this->hasMany(Shortlink::class);
    }

    public function baseUrl(): string
    {
        return $this->scheme.'://'.$this->host;
    }

    /**
     * The DNS TXT record value users must add to prove ownership.
     */
    public function expectedTxt(): string
    {
        return $this->verification_token;
    }

    /**
     * Whether this is a system domain (available to all users).
     */
    public function isSystem(): bool
    {
        return $this->user_id === null;
    }

    /**
     * Whether the bare domain should serve the owner's biolink.
     */
    public function targetsBiolink(): bool
    {
        return $this->target_type === self::TARGET_BIOLINK;
    }

    /**
     * The leftmost DNS label of the host, e.g. "links" from "links.brand.com".
     * Bare apex hosts ("brand.com") are represented as "@".
     */
    public function dnsName(): string
    {
        return substr_count($this->host, '.') === 1 ? '@' : Str::before($this->host, '.');
    }

    /**
     * Demote every domain so at most one carries the primary flag.
     */
    public static function clearPrimary(): void
    {
        static::query()->where('is_primary', true)->update(['is_primary' => false]);
    }

    /**
     * Mark this domain verified.
     */
    public function markVerified(): void
    {
        $this->update(['is_verified' => true, 'verified_at' => now()]);
    }

    /**
     * The bare hostname (no scheme) a custom domain must be pointed at with a
     * CNAME record, e.g. "https://bezn.me" → "bezn.me".
     *
     * Resolution (see SiteSettings::cnameTarget): admin "cname_target"
     * setting → SHORTLINK_CNAME_TARGET env → host of the effective base URL.
     * When the main domain sits behind a CDN like Cloudflare, the admin should
     * set a DNS-only alias host (e.g. "origin.bezn.me" → origin IP) so a user
     * CNAME chain terminates on the origin server instead of the CDN edge —
     * a proxied cross-account CNAME would be blocked (Cloudflare Error 1014
     * "CNAME Cross-User Banned").
     */
    public function cnameTarget(): string
    {
        return \App\Support\SiteSettings::cnameTarget();
    }

    /**
     * Live check of the DNS records / routing the owner must provide, resolved
     * through public/global DNS (so the verification cannot be faked):
     *
     * - CNAME / routing: this host must either carry a CNAME to
     *   {@see cnameTarget()} or actually reach the BeznLink origin (checked by
     *   an HTTP probe — apex domains behind a CDN like Cloudflare flatten the
     *   CNAME into A records, so the probe is the reliable signal there).
     *   System domains are our own and have no CNAME delegation.
     * - TXT: the ownership token must be present.
     *
     * @return array{cname: bool, txt: bool}
     */
    public function dnsStatus(): array
    {
        if (config('shortlink.auto_verify_domains', false)) {
            return ['cname' => true, 'txt' => true];
        }

        $cname = $this->isSystem();
        $txt = false;
        $target = strtolower($this->cnameTarget());
        $resolver = app(\App\Support\DnsResolver::class);

        if (! $cname) {
            foreach ($resolver->records($this->host, DNS_CNAME) as $record) {
                if (strtolower(rtrim((string) ($record['target'] ?? ''), '.')) === $target) {
                    $cname = true;
                    break;
                }
            }

            if (! $cname && $resolver->reachesOrigin($this->host)) {
                $cname = true;
            }
        }

        foreach ($resolver->records($this->host, DNS_TXT) as $record) {
            if (($record['txt'] ?? '') === $this->expectedTxt()) {
                $txt = true;
                break;
            }
        }

        return compact('cname', 'txt');
    }

    /**
     * Both the CNAME delegation (user domains) and the ownership TXT record
     * must be live in public DNS.
     */
    public function allDnsRecordsValid(): bool
    {
        $status = $this->dnsStatus();

        return $status['cname'] && $status['txt'];
    }

    /**
     * Prove ownership against live DNS. In auto-verify mode any domain passes;
     * otherwise the CNAME delegation (user domains only) and the expected TXT
     * record must both be present in public DNS.
     */
    public function verifyWithDns(): bool
    {
        if (config('shortlink.auto_verify_domains', false)) {
            $this->markVerified();

            return true;
        }

        if (! $this->allDnsRecordsValid()) {
            return false;
        }

        $this->markVerified();

        return true;
    }
}
