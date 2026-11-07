<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForgotPasswordHelpTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_points_to_docs_help_section(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('panduan bantuan')
            ->assertSee(route('docs').'#bantuan', false);
    }

    public function test_docs_page_has_a_bantuan_section_with_reset_flow(): void
    {
        $this->get(route('docs'))
            ->assertOk()
            ->assertSee('Bantuan &amp; lupa password', false)
            ->assertSee('Hubungi admin')
            ->assertSee('password baru')
            ->assertSee('Profil → Ubah Password');
    }

    public function test_contact_page_describes_the_admin_reset_flow(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Lupa password?')
            ->assertSee('support@beznproject.com')
            ->assertSee('Admin akan mereset');
    }

    public function test_login_page_has_forgot_password_link(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'))
            ->assertSee('Lupa password?');
    }
}
