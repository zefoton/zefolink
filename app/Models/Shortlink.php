<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shortlink extends Model
{
    use HasFactory;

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
     * custom domain, then falls back to the configured base URL.
     */
    public function baseUrl(): string
    {
        if ($this->domain_id) {
            $domain = $this->relationLoaded('domain') ? $this->domain : $this->domain()->first();
            if ($domain && $domain->is_verified) {
                return $domain->baseUrl();
            }
        }

        // Primary system domain (available to all users)
        $primaryDomain = \App\Models\Domain::where('is_primary', true)
            ->where('is_verified', true)
            ->whereNull('user_id')
            ->first();

        if ($primaryDomain) {
            return $primaryDomain->baseUrl();
        }

        // Admin setting override
        $setting = \App\Models\Setting::where('key', 'base_url')->value('value');
        if ($setting) {
            return $setting;
        }

        return config('shortlink.base_url');
    }

    public function shortUrl(): string
    {
        return $this->baseUrl().'/'.$this->short_code;
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
