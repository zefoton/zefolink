<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\UsesOrderedUuids;

class Shortlink extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'domain_id',
        'original_url',
        'short_code',
        'custom_name',
        'description',
        'qr_code',
        'expires_at',
        'is_active',
        'password',
        'click_count',
        'creator_ip',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class, 'link_id')->where('link_type', 'shortlink');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isProtected(): bool
    {
        return ! empty($this->password);
    }

    public function isAnonymous(): bool
    {
        return $this->user_id === null;
    }

    /**
     * The base domain used to build this link's short URL. Prefers an attached
     * custom domain, then falls back to the system-wide configured base URL.
     */
    public function baseUrl(): string
    {
        if ($this->domain_id) {
            $domain = $this->relationLoaded('domain') ? $this->domain : $this->domain()->first();
            if ($domain && $domain->is_verified) {
                return $domain->baseUrl();
            }
        }

        return \App\Support\SiteSettings::baseUrl();
    }

    public function shortUrl(): string
    {
        return $this->baseUrl().'/'.$this->short_code;
    }

    /**
     * (Re)generate the embedded QR code for this link's current short URL.
     */
    public function regenerateQr(): void
    {
        $this->refresh();
        $this->forceFill([
            'qr_code' => app(\App\Services\QRCodeGenerator::class)->dataUri($this->shortUrl()),
        ])->save();
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
