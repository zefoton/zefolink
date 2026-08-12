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
        return SiteSettings::baseUrl().'/@'.$this->username;
    }

    /**
     * The custom domain (verified, biolink-targeting) the owner picked to serve
     * this biolink, or null when the default base URL is used.
     */
    public function accessDomain(): ?Domain
    {
        if (! $this->custom_domain) {
            return null;
        }

        return Domain::where('host', $this->custom_domain)->first();
    }

    /**
     * Fully-resolved public URL honoring the selected access domain.
     */
    public function effectiveUrl(): string
    {
        $domain = $this->accessDomain();

        if ($domain) {
            return $domain->baseUrl();
        }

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
