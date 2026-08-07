<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Concerns\UsesOrderedUuids;

class Biolink extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'username',
        'display_name',
        'bio',
        'profile_image',
        'background_color',
        'background_gradient',
        'background_image',
        'button_style',
        'theme_mode',
        'custom_domain',
        'view_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BiolinkItem::class)->orderBy('order');
    }

    public function visibleItems(): HasMany
    {
        return $this->items()->where('is_visible', true);
    }

    public function publicUrl(): string
    {
        return \App\Support\SiteSettings::baseUrl().'/@'.$this->username;
    }
}
