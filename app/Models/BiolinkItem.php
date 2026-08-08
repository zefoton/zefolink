<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BiolinkItem extends Model
{
    use HasFactory, UsesOrderedUuids;

    public const TYPES = [
        'link',
        'social',
        'video',
        'gallery',
        'contact',
        'product',
        'donate',
    ];

    protected $fillable = [
        'biolink_id',
        'title',
        'url',
        'type',
        'content',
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
            'content' => 'array',
        ];
    }

    /**
     * `clicks` has no foreign key (link_id is polymorphic across link types),
     * so analytics rows are purged here instead of by a DB cascade.
     */
    protected static function booted(): void
    {
        static::deleting(function (self $item) {
            Click::where('link_type', 'biolink')->where('link_id', $item->id)->delete();
        });
    }

    public function biolink(): BelongsTo
    {
        return $this->belongsTo(Biolink::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class, 'link_id')->where('link_type', 'biolink');
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'social' => 'Sosial media',
            'video' => 'Video',
            'gallery' => 'Galeri',
            'contact' => 'Kontak',
            'product' => 'Produk',
            'donate' => 'Donasi',
            default => 'Link',
        };
    }

    public function typeIcon(): string
    {
        if ($this->type === 'social') {
            return is_array($this->content) && isset($this->content['platform'])
                ? $this->content['platform']
                : 'link';
        }

        return match ($this->type) {
            'video' => 'video',
            'gallery' => 'image',
            'contact' => 'mail',
            'product' => 'tag',
            'donate' => 'heart',
            default => 'link',
        };
    }
}
