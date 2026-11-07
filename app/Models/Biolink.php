<?php

namespace App\Models;

use App\Models\Concerns\UsesOrderedUuids;
use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Biolink extends Model
{
    use HasFactory, UsesOrderedUuids;

    protected $fillable = [
        'user_id',
        'display_name',
        'bio',
        'profile_image',
        'background_color',
        'background_gradient',
        'background_image',
        'button_style',
        'theme_mode',
        'font_family',
        'buttons_align',
        'theme',
        'button_color',
        'button_text_color',
        'text_color',
        'secondary_color',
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
        return SiteSettings::baseUrl().'/@'.$this->username;
    }

    /**
     * Fully-resolved public URL for this biolink.
     */
    public function effectiveUrl(): string
    {
        return $this->publicUrl();
    }

    /**
     * The biolink page username comes from the owner's account — there is no
     * separate biolinks.username column. Kept as an accessor so all existing
     * `$biolink->username` usages keep working.
     */
    public function getUsernameAttribute(): ?string
    {
        return $this->user?->username;
    }
}
