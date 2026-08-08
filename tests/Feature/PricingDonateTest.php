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
            ->assertSee('Bantu Komputasi dan Pengembangan')
            ->assertSee('teer.id/beznproject');
    }

    public function test_pricing_page_shows_selfhost_discount(): void
    {
        $this->get(route('pricing'))
            ->assertOk()
            ->assertSee('Rp 1.499.999')
            ->assertSee('Rp 10.000.000')
            ->assertSee('Diskon 85%')
            ->assertSee('Free setup di VPS')
            ->assertSee('Support langsung');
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
        $user->shortlinks()->create([
            'original_url' => 'https://example.com',
            'short_code' => 'sidbar',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('teer.id/beznproject')
            ->assertSee('Donasi');
    }
}
