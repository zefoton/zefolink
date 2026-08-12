<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\UsesOrderedUuids;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, UsesOrderedUuids;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'profile_image',
        'plan',
        'plan_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $attributes = [
        'login_count' => 0,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'last_login_at' => 'datetime',
            'previous_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function shortlinks(): HasMany
    {
        return $this->hasMany(Shortlink::class);
    }

    public function biolink(): HasOne
    {
        return $this->hasOne(Biolink::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function domainRequests(): HasMany
    {
        return $this->hasMany(DomainRequest::class);
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(LoginLog::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Find a user by email or username (case-insensitive on username).
     */
    public function scopeFindByLogin($query, string $login): void
    {
        $query->where('email', $login)
            ->orWhereRaw('LOWER(username) = ?', [mb_strtolower(trim($login))]);
    }

    /**
     * Whether this user's plan is allowed to attach custom domains.
     */
    public function canUseCustomDomains(): bool
    {
        return in_array($this->plan, config('shortlink.custom_domain_plans', []), true);
    }

    /**
     * Whether this user has a paid plan (anything beyond free).
     */
    public function isPaid(): bool
    {
        return $this->plan !== 'free';
    }

    /**
     * Days without a login, or null when the account never signed in.
     */
    public function daysSinceLastLogin(): ?int
    {
        return $this->last_login_at?->diffInDays(now());
    }

    /**
     * Activity bucket used by the admin panel:
     *   never    — registered but never signed in
     *   active   — signed in within the last 7 days
     *   idle     — signed in within the last 30 days
     *   dormant  — no login for over 30 days
     */
    public function activityStatus(): string
    {
        $days = $this->daysSinceLastLogin();

        return match (true) {
            $days === null => 'never',
            $days <= 7 => 'active',
            $days <= 30 => 'idle',
            default => 'dormant',
        };
    }

    public function activityLabel(): string
    {
        return match ($this->activityStatus()) {
            'never' => 'Belum pernah login',
            'active' => 'Aktif',
            'idle' => 'Jarang',
            default => 'Dorman',
        };
    }
}
