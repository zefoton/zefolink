<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardSeparationTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'siadmin']);
    }

    protected function regularUser(): User
    {
        return User::factory()->create(['username' => 'siuser']);
    }

    public function test_admin_login_redirects_to_admin_panel(): void
    {
        $admin = $this->admin();

        $this->post('/login', [
            'login' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_hitting_user_dashboard_redirects_to_admin_panel(): void
    {
        $this->actingAs($this->admin())
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.index'));
    }

    public function test_admin_visiting_login_page_is_redirected_to_admin_panel(): void
    {
        $this->actingAs($this->admin())
            ->get('/login')
            ->assertRedirect(route('admin.index'));
    }

    public function test_regular_user_still_reaches_dashboard(): void
    {
        $this->actingAs($this->regularUser())
            ->get(route('dashboard'))
            ->assertOk();
    }
}
