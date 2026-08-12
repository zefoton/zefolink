<?php

namespace Tests\Feature;

use App\Models\Domain;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDomainVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'admindomainverify']);
    }

    public function test_update_cname_target_requires_admin(): void
    {
        $user = User::factory()->create(['username' => 'bukanadmin']);

        $this->actingAs($user)
            ->put(route('admin.domains.cname-target'), ['cname_target' => 'origin.bezn.me'])
            ->assertForbidden();
    }

    public function test_admin_can_save_cname_target_and_it_becomes_effective(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.domains.cname-target'), ['cname_target' => 'origin.bezn.me'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertSame('origin.bezn.me', SiteSettings::get('cname_target'));
        $this->assertSame('origin.bezn.me', SiteSettings::cnameTarget());
        $this->assertSame('origin.bezn.me', (new Domain)->cnameTarget());
    }

    public function test_admin_can_clear_cname_target_and_it_falls_back(): void
    {
        SiteSettings::set('cname_target', 'origin.bezn.me');

        $this->actingAs($this->admin())
            ->put(route('admin.domains.cname-target'), ['cname_target' => ''])
            ->assertRedirect();

        $this->assertSame('', SiteSettings::get('cname_target'));
        $this->assertNotSame('origin.bezn.me', SiteSettings::cnameTarget());
    }

    public function test_cname_target_rejects_scheme_and_path(): void
    {
        $admin = $this->admin();

        foreach (['https://origin.bezn.me', 'origin.bezn.me/x', 'not a host'] as $bad) {
            $this->actingAs($admin)
                ->put(route('admin.domains.cname-target'), ['cname_target' => $bad])
                ->assertSessionHasErrors('cname_target');
        }
    }

    public function test_cname_target_setting_shows_on_admin_domains_page(): void
    {
        SiteSettings::set('cname_target', 'origin.bezn.me');

        $this->actingAs($this->admin())
            ->get(route('admin.domains'))
            ->assertOk()
            ->assertSee('origin.bezn.me');
    }
}
