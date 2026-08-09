<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\DomainRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomDomainMarketingTest extends TestCase
{
    use RefreshDatabase;

    private const DONATE_URL = 'https://teer.id/beznproject';

    protected function user(string $username): User
    {
        return User::factory()->create(['username' => $username]);
    }

    public function test_bio_marketing_page_shows_custom_domain_section(): void
    {
        $this->get(route('bio'))
            ->assertOk()
            ->assertSee('Custom Domain')
            ->assertSee('Biolink tampil di domain sendiri')
            ->assertSee('https://namakamu.id')
            ->assertSee('Ajukan Domain Kustom');
    }

    public function test_home_page_custom_domain_section_ties_into_donation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ajukan Domain')
            ->assertSee('https://links.brand.com/kampanye')
            ->assertSee(self::DONATE_URL);
    }

    public function test_sitemap_no_longer_lists_selfhosting_paths(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('/pricing')
            ->assertDontSee('/self-hosting')
            ->assertDontSee('selfhost')
            ->assertSee('urlset');
    }

    public function test_dashboard_biolink_settings_shows_custom_domain_card(): void
    {
        $user = $this->user('pemiliklink');

        $this->actingAs($user)
            ->get(route('biolink.edit'))
            ->assertOk()
            ->assertSee('Domain Sendiri')
            ->assertSee('Ajukan Domain')
            ->assertSee(self::DONATE_URL);
    }

    public function test_dashboard_biolink_settings_shows_verified_domain_state(): void
    {
        $user = $this->user('domainaktif');
        $domain = Domain::create([
            'user_id' => $user->id,
            'host' => 'links.brand.com',
            'scheme' => 'https',
            'is_verified' => true,
            'is_primary' => false,
            'target_type' => Domain::TARGET_BIOLINK,
        ]);
        $request = DomainRequest::factory()->for($user)->create([
            'requested_host' => 'links.brand.com',
            'status' => DomainRequest::STATUS_VERIFIED,
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('biolink.edit'))
            ->assertOk()
            ->assertSee('Domain Sendiri')
            ->assertSee('Terverifikasi')
            ->assertSee('https://links.brand.com')
            ->assertSee('Biolink kamu tampil langsung di root domain.');
    }

    public function test_dashboard_biolink_settings_shows_unverified_domain_state(): void
    {
        $user = $this->user('domainbaru');
        $domain = Domain::create([
            'user_id' => $user->id,
            'host' => 'links.brand.com',
            'scheme' => 'https',
            'is_verified' => false,
            'is_primary' => false,
            'target_type' => Domain::TARGET_REDIRECT,
        ]);
        DomainRequest::factory()->for($user)->create([
            'requested_host' => 'links.brand.com',
            'status' => DomainRequest::STATUS_ACCEPTED,
            'domain_id' => $domain->id,
        ]);

        $this->actingAs($user)
            ->get(route('biolink.edit'))
            ->assertOk()
            ->assertSee('Domain Sendiri')
            ->assertSee('Menunggu Verifikasi DNS')
            ->assertSee('Verifikasi DNS Sekarang');
    }

    public function test_public_biolink_page_includes_donation_link(): void
    {
        $user = $this->user('donasilink');
        $user->biolink()->create(['display_name' => 'Contoh Biolink']);

        $this->get(route('biolink.public', $user->username))
            ->assertOk()
            ->assertSee('Dukung BeznLink')
            ->assertSee(self::DONATE_URL)
            ->assertSee('Powered by BeznLink');
    }
}