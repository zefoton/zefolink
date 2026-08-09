<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingDonateTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_page_shows_donation_tier(): void
    {
        $this->get(route('pricing'))
            ->assertOk()
            ->assertSee('Donasi')
            ->assertSee('custom domain')
            ->assertSee('Ajukan Domain Kustom')
            ->assertSee('teer.id/beznproject')
            ->assertSee('Donasi Sekarang');
    }

    public function test_pricing_page_lists_gratis_tier(): void
    {
        $this->get(route('pricing'))
            ->assertOk()
            ->assertSee('Gratis')
            ->assertSee('Rp 0')
            ->assertSee('Mulai Gratis Sekarang');
    }

    public function test_pricing_page_no_longer_mentions_selfhosting(): void
    {
        $this->get(route('pricing'))
            ->assertOk()
            ->assertDontSee('Self-Hosting')
            ->assertDontSee('Rp 1.499.999')
            ->assertDontSee('Rp 10.000.000')
            ->assertDontSee('Free setup di VPS');
    }

    public function test_public_navbar_and_footer_link_to_donation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('teer.id/beznproject')
            ->assertSee('Donasi');
    }

    public function test_splash_page_links_to_donation(): void
    {
        $user = User::factory()->create(['username' => 'splash']);
        $link = $user->shortlinks()->create([
            'original_url' => 'https://example.com',
            'short_code' => 'spash1',
            'is_active' => true,
        ]);

        $this->get(route('shortlink.redirect', $link->short_code))
            ->assertOk()
            ->assertSee('teer.id/beznproject')
            ->assertSee('Dukung BeznLink');
    }

    public function test_dashboard_sidebar_links_to_donation(): void
    {
        $user = User::factory()->create(['username' => 'sidb']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('teer.id/beznproject')
            ->assertSee('Donasi');
    }
}
