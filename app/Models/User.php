<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, UsesOrderedUuids;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_image',
        'plan',
        'plan_expires_at',
        'timezone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'plan_expires_at' => 'datetime',
            'password' => 'hashed',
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

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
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
}
