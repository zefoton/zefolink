<?php

namespace Tests\Feature\Auth;

use App\Mail\ResetPasswordOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ForgotPasswordOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Lupa Kata Sandi');
    }

    public function test_otp_is_sent_when_valid_email_requested(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@mysrc.me',
        ]);

        $response = $this->post('/forgot-password', [
            'email' => 'user@mysrc.me',
        ]);

        $response->assertRedirect(route('password.reset'));
        $this->assertDatabaseHas('email_otps', [
            'email' => 'user@mysrc.me',
            'type' => OtpService::TYPE_RESET_PASSWORD,
        ]);

        Mail::assertSent(ResetPasswordOtpMail::class, function ($mail) {
            return $mail->hasTo('user@mysrc.me');
        });
    }

    public function test_requesting_otp_with_unknown_email_fails(): void
    {
        Mail::fake();

        $response = $this->post('/forgot-password', [
            'email' => 'notfound@mysrc.me',
        ]);

        $response->assertSessionHasErrors('email');
        Mail::assertNothingSent();
    }

    public function test_user_can_reset_password_with_valid_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'user@mysrc.me',
            'password' => Hash::make('oldpassword'),
        ]);

        EmailOtp::create([
            'email' => 'user@mysrc.me',
            'code' => '123456',
            'type' => OtpService::TYPE_RESET_PASSWORD,
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->post('/reset-password', [
            'email' => 'user@mysrc.me',
            'otp' => '123456',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
        $this->assertDatabaseMissing('email_otps', [
            'email' => 'user@mysrc.me',
            'type' => OtpService::TYPE_RESET_PASSWORD,
        ]);
    }

    public function test_reset_password_fails_with_invalid_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'user@mysrc.me',
            'password' => Hash::make('oldpassword'),
        ]);

        EmailOtp::create([
            'email' => 'user@mysrc.me',
            'code' => '123456',
            'type' => OtpService::TYPE_RESET_PASSWORD,
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->post('/reset-password', [
            'email' => 'user@mysrc.me',
            'otp' => '999999',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $response->assertSessionHasErrors('otp');
        $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));
    }
}
