<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use UsesOrderedUuids;

    protected $fillable = [
        'script',
        'is_active',
        'impressions',
        'clicks',
        'last_impression_at',
        'last_click_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'impressions' => 'integer',
            'clicks' => 'integer',
            'last_impression_at' => 'datetime',
            'last_click_at' => 'datetime',
        ];
    }
}
