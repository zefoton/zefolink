<?php

namespace Tests\Feature;

use App\Mail\TestEmailMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_mail_test_command_sends_email(): void
    {
        Mail::fake();

        $this->artisan('mail:test target@mysrc.me')
            ->expectsOutputToContain('Sukses')
            ->assertSuccessful();

        Mail::assertSent(TestEmailMail::class, function ($mail) {
            return $mail->hasTo('target@mysrc.me');
        });
    }

    public function test_admin_can_send_test_email_from_settings(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.settings.test-email'), [
                'test_email' => 'admin@mysrc.me',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Mail::assertSent(TestEmailMail::class, function ($mail) {
            return $mail->hasTo('admin@mysrc.me');
        });
    }

    public function test_regular_user_cannot_send_test_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->post(route('admin.settings.test-email'), [
                'test_email' => 'admin@mysrc.me',
            ]);

        $response->assertForbidden();
        Mail::assertNothingSent();
    }

    public function test_admin_can_update_mail_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.settings.mail'), [
                'mail_mailer' => 'smtp',
                'mail_host' => 'smtp-relay.brevo.com',
                'mail_port' => 587,
                'mail_encryption' => 'tls',
                'mail_username' => 'testuser@domain.com',
                'mail_password' => 'secret123',
                'mail_from_address' => 'sender@mysrc.me',
                'mail_from_name' => 'mysrc.me Mailer',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertEquals('smtp-relay.brevo.com', \App\Support\SiteSettings::get('mail_host'));
        $this->assertEquals('testuser@domain.com', \App\Support\SiteSettings::get('mail_username'));
        $this->assertEquals('smtp', config('mail.default'));
        $this->assertEquals('smtp-relay.brevo.com', config('mail.mailers.smtp.host'));
    }

    public function test_regular_user_cannot_update_mail_settings(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)
            ->put(route('admin.settings.mail'), [
                'mail_mailer' => 'smtp',
                'mail_host' => 'smtp-relay.brevo.com',
                'mail_port' => 587,
                'mail_encryption' => 'tls',
                'mail_username' => 'testuser@domain.com',
                'mail_from_address' => 'sender@mysrc.me',
                'mail_from_name' => 'mysrc.me Mailer',
            ]);

        $response->assertForbidden();
    }
}
