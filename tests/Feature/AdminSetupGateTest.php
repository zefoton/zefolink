<?php

namespace Tests\Feature;

use App\Models\Biolink;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSetupGateTest extends TestCase
{
    use RefreshDatabase;

    protected function withoutAdminCredentials(): void
    {
        config(['shortlink.admin_email' => null, 'shortlink.admin_password' => null]);
    }

    public function test_login_and_register_blocked_when_admin_credentials_empty(): void
    {
        $this->withoutAdminCredentials();

        $this->get('/login')->assertStatus(503)->assertSee('pendaftaran belum aktif');
        $this->get('/register')->assertStatus(503);
    }

    public function test_login_and_register_submissions_rejected_when_credentials_empty(): void
    {
        $this->withoutAdminCredentials();

        $user = User::factory()->create(['password' => bcrypt('rahasia-kuat')]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia-kuat',
        ])->assertStatus(503);

        $this->assertGuest();

        $this->post('/register', [
            'name' => 'Nadia',
            'username' => 'nadia',
            'email' => 'nadia@example.com',
            'password' => 'rahasia-kuat',
            'password_confirmation' => 'rahasia-kuat',
        ])->assertStatus(503);

        $this->assertDatabaseMissing('users', ['email' => 'nadia@example.com']);
    }

    public function test_gate_requires_both_email_and_password(): void
    {
        config(['shortlink.admin_email' => 'admin@test.local', 'shortlink.admin_password' => null]);
        $this->get('/login')->assertStatus(503);

        config(['shortlink.admin_email' => null, 'shortlink.admin_password' => 'secret']);
        $this->get('/login')->assertStatus(503);
    }

    public function test_landing_page_still_works_when_login_blocked(): void
    {
        $this->withoutAdminCredentials();

        $this->get('/')->assertOk();
    }

    public function test_public_shortlink_still_works_when_login_blocked(): void
    {
        $this->withoutAdminCredentials();

        Shortlink::create([
            'original_url' => 'https://example.com',
            'short_code' => 'abc123',
            'is_active' => true,
        ]);

        $this->get('/abc123')->assertOk()->assertSee('Mengalihkan Anda');
    }

    public function test_public_biolink_still_works_when_login_blocked(): void
    {
        $this->withoutAdminCredentials();

        $user = User::factory()->create();
        Biolink::create([
            'user_id' => $user->id,
            'username' => 'nadia',
            'display_name' => 'Nadia',
        ]);

        $this->get('/@nadia')->assertOk()->assertSee('Nadia');
    }

    public function test_login_and_register_reachable_when_admin_configured(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }
}
