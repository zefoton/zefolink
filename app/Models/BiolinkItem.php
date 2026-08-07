<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\UsesOrderedUuids;

class BiolinkItem extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'biolink_id',
        'title',
        'url',
        'icon',
        'icon_color',
        'is_visible',
        'order',
        'click_count',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function biolink(): BelongsTo
    {
        return $this->belongsTo(Biolink::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class, 'link_id')->where('link_type', 'biolink');
    }
}
