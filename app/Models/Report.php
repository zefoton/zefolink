<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\UsesOrderedUuids;

class Report extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'reporter_email',
        'reported_url',
        'category',
        'message',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
