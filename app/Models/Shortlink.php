<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use App\Services\QRCodeGenerator;
use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /**
     * `clicks` has no foreign key (link_id is polymorphic across link types),
     * so analytics rows are purged here instead of by a DB cascade.
     */
    protected static function booted(): void
    {
        static::deleting(function (self $shortlink) {
            Click::where('link_type', 'shortlink')->where('link_id', $shortlink->id)->delete();
        });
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

        return SiteSettings::baseUrl();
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
            'qr_code' => app(QRCodeGenerator::class)->dataUri($this->shortUrl()),
        ])->save();
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
