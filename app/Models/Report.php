<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use App\Support\AdminNotifications;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'type',
        'reporter_email',
        'reported_url',
        'category',
        'message',
        'status',
    ];

    public const TYPES = ['abuse', 'bug'];

    public const BUG_CATEGORIES = [
        'shortlink' => 'Shortlink / Redirect',
        'biolink' => 'Biolink',
        'analytics' => 'Analytics',
        'dashboard' => 'Dashboard',
        'auth' => 'Login / Pendaftaran',
        'qr' => 'QR Code',
        'other' => 'Lainnya',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
}
