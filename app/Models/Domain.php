<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Domain extends Model
{
    use HasFactory;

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
}

