<?php

namespace Tests\Feature\Auth;

use App\Mail\RegisterOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegisterOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_sends_otp_and_redirects_to_verification(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Demo User',
            'username' => 'demouser',
            'email' => 'demo@mysrc.me',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('register.verify.create'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'demo@mysrc.me']);

        $this->assertDatabaseHas('email_otps', [
            'email' => 'demo@mysrc.me',
            'type' => 'register',
        ]);

        Mail::assertSent(RegisterOtpMail::class, function ($mail) {
            return $mail->hasTo('demo@mysrc.me');
        });
    }

    public function test_valid_otp_verifies_and_activates_account(): void
    {
        EmailOtp::create([
            'email' => 'demo@mysrc.me',
            'code' => '654321',
            'type' => 'register',
            'payload' => [
                'name' => 'Demo User',
                'username' => 'demouser',
                'email' => 'demo@mysrc.me',
                'password' => Hash::make('secret1234'),
            ],
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->withSession(['register_email' => 'demo@mysrc.me'])
            ->post('/register/verify', [
                'email' => 'demo@mysrc.me',
                'otp' => '654321',
            ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'demo@mysrc.me')->first();
        $this->assertNotNull($user);
        $this->assertEquals('demouser', $user->username);
        $this->assertNotNull($user->biolink);

        $this->assertDatabaseMissing('email_otps', [
            'email' => 'demo@mysrc.me',
            'type' => 'register',
        ]);
    }

    public function test_invalid_otp_fails_registration_verification(): void
    {
        EmailOtp::create([
            'email' => 'demo@mysrc.me',
            'code' => '654321',
            'type' => 'register',
            'payload' => [
                'name' => 'Demo User',
                'username' => 'demouser',
                'email' => 'demo@mysrc.me',
                'password' => Hash::make('secret1234'),
            ],
            'expires_at' => now()->addMinutes(15),
        ]);

        $response = $this->withSession(['register_email' => 'demo@mysrc.me'])
            ->post('/register/verify', [
                'email' => 'demo@mysrc.me',
                'otp' => '000000',
            ]);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'demo@mysrc.me']);
    }
}
