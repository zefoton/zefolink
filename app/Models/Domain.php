<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Domain extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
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
            $domain->verification_token ??= 'mysrc-verify-'.Str::lower(Str::random(40));
        });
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
}
