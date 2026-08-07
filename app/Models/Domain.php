<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\UsesOrderedUuids;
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
        'verification_token',
        'verified_at',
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
            $domain->verification_token ??= 'bezn-verify-'.Str::lower(Str::random(24));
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
     * Prove ownership: in auto-verify mode any domain passes; otherwise the
     * expected TXT record must be present in DNS.
     */
    public function verifyWithDns(): bool
    {
        if (config('shortlink.auto_verify_domains', false)) {
            $this->markVerified();

            return true;
        }

        $records = @dns_get_record($this->host, DNS_TXT) ?: [];
        $values = array_map(fn (array $record): string => $record['txt'] ?? '', $records);

        if (! in_array($this->expectedTxt(), $values, true)) {
            return false;
        }

        $this->markVerified();

        return true;
    }
}

