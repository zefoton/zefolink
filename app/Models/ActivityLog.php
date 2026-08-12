<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory, UsesOrderedUuids;

    // actor_type values
    public const ACTOR_USER = 'user';
    public const ACTOR_ADMIN = 'admin';
    public const ACTOR_SYSTEM = 'system';

    protected $fillable = [
        'user_id',
        'actor_type',
        'action',
        'description',
        'metadata',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actorLabel(): string
    {
        return match ($this->actor_type) {
            self::ACTOR_SYSTEM => 'Sistem',
            self::ACTOR_ADMIN => 'Admin',
            default => 'User',
        };
    }
}