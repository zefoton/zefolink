<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortlinkDomainTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        return User::factory()->create(['username' => 'pemilihdomain']);
    }

    protected function systemDomain(string $host, bool $primary = false): Domain
    {
        return Domain::create([
            'host' => $host,
            'scheme' => 'https',
            'is_verified' => true,
            'is_primary' => $primary,
        ]);
    }

    public function test_system_domain_appears_in_the_create_form(): void
    {
        $domain = $this->systemDomain('mysrc.me');
        $this->actingAs($this->user())
            ->get(route('shortlinks.create'))
            ->assertOk()
            ->assertSee('mysrc.me');
    }

    public function test_unverified_domain_is_not_offered(): void
    {
        Domain::create([
            'host' => 'belum-verified.dev',
            'scheme' => 'https',
            'is_verified' => false,
        ]);

        $this->actingAs($this->user())
            ->get(route('shortlinks.create'))
            ->assertOk()
            ->assertDontSee('belum-verified.dev');
    }

    public function test_user_can_pick_a_verified_system_domain(): void
    {
        $user = $this->user();
        $domain = $this->systemDomain('mysrc.me', primary: true);

        $this->actingAs($user)
            ->post(route('shortlinks.store'), [
                'original_url' => 'https://example.com/artikel',
                'domain_id' => $domain->id,
            ])
            ->assertRedirect(route('shortlinks.index'));

        $this->assertDatabaseHas('shortlinks', [
            'user_id' => $user->id,
            'domain_id' => $domain->id,
            'original_url' => 'https://example.com/artikel',
        ]);
    }

    public function test_short_url_uses_the_chosen_domain(): void
    {
        $user = $this->user();
        $domain = $this->systemDomain('mysrc.me', primary: true);

        $link = $user->shortlinks()->create([
            'domain_id' => $domain->id,
            'original_url' => 'https://example.com',
            'short_code' => 'dom1',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('shortlinks.index'))
            ->assertOk()
            ->assertSee('https://mysrc.me/dom1');
    }
}
