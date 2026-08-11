<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use App\Support\AdminNotifications;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A user's request to use their own domain (donation-gated). The admin reviews
 * it (accept/decline) and, once accepted, the flow moves to DNS verification
 * which the user performs themselves.
 */
class DomainRequest extends Model
{
    use HasFactory, UsesOrderedUuids;

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_VERIFIED = 'verified';

    public const TARGET_BIOLINK = 'biolink';
    public const TARGET_REDIRECT = 'redirect';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_DECLINED,
        self::STATUS_VERIFIED,
    ];

    public const TARGETS = [
        self::TARGET_BIOLINK,
        self::TARGET_REDIRECT,
    ];

    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone',
        'donor_name',
        'requested_host',
        'purpose',
        'institution',
        'target_type',
        'status',
        'tos_agreed',
        'privacy_agreed',
        'donation_confirmed',
        'accept_notifications',
        'domain_id',
        'reviewed_at',
        'mail_subject',
        'mail_body',
    ];

    protected function casts(): array
    {
        return [
            'tos_agreed' => 'boolean',
            'privacy_agreed' => 'boolean',
            'donation_confirmed' => 'boolean',
            'accept_notifications' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Any write invalidates the admin sidebar badge counters.
     */
    protected static function booted(): void
    {
        $flush = fn () => AdminNotifications::flush();

        static::created($flush);
        static::updated($flush);
        static::deleted($flush);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isAccepted(): bool
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    public function isDeclined(): bool
    {
        return $this->status === self::STATUS_DECLINED;
    }

    /**
     * DNS verified — the domain is ready to use for shortlinks/biolink.
     */
    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function targetsBiolink(): bool
    {
        return $this->target_type === self::TARGET_BIOLINK;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Review',
            self::STATUS_ACCEPTED => 'Disetujui',
            self::STATUS_DECLINED => 'Ditolak',
            self::STATUS_VERIFIED => 'Terverifikasi',
            default => $this->status,
        };
    }

    public function targetLabel(): string
    {
        return $this->targetsBiolink() ? 'Ke biolink saya' : 'Redirect ke domain utama';
    }
}
