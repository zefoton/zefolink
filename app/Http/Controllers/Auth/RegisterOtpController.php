<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisterOtpController extends Controller
{
    /**
     * Display the OTP verification screen for newly registered accounts.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('register_email', $request->query('email', ''));

        if (! $email) {
            return redirect()->route('register');
        }

        return view('auth.register-verify', [
            'email' => $email,
        ]);
    }

    /**
     * Verify OTP and finalize the user account creation.
     */
    public function verify(Request $request, OtpService $otpService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'otp' => ['required', 'string', 'min:6', 'max:10'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.min' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $email = strtolower(trim((string) $request->email));
        $otp = trim((string) $request->otp);

        $payload = $otpService->verify($email, OtpService::TYPE_REGISTER, $otp);

        if ($payload === null) {
            throw ValidationException::withMessages([
                'otp' => 'Kode OTP salah atau telah kadaluarsa. Silakan periksa kembali atau kirim ulang kode.',
            ]);
        }

        // Check if user was already created (e.g. double submit)
        if (User::where('email', $email)->exists()) {
            return redirect()->route('login')->with('status', 'Akun Anda telah terdaftar. Silakan masuk.');
        }

        $user = User::create([
            'name' => $payload['name'] ?? 'User',
            'username' => $payload['username'] ?? strstr($email, '@', true),
            'email' => $email,
            'password' => $payload['password'], // already hashed in RegisteredUserController
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Auto-provision a biolink
        $user->biolink()->create([
            'display_name' => $user->name,
        ]);

        event(new Registered($user));

        Auth::login($user);

        $request->session()->forget('register_email');

        return redirect(route('dashboard', absolute: false))->with('status', 'Email berhasil diverifikasi! Selamat datang di mysrc.me.');
    }

    /**
     * Resend verification OTP code.
     */
    public function resend(Request $request, OtpService $otpService): RedirectResponse
    {
        $email = $request->session()->get('register_email') ?: strtolower(trim((string) $request->email));

        if (! $email) {
            return redirect()->route('register')->withErrors(['email' => 'Sesi telah berakhir. Silakan isi form pendaftaran kembali.']);
        }

        // Find existing pending registration payload
        $existing = EmailOtp::where('email', $email)
            ->where('type', OtpService::TYPE_REGISTER)
            ->first();

        if (! $existing || empty($existing->payload)) {
            return redirect()->route('register')->withErrors(['email' => 'Data pendaftaran tidak ditemukan. Silakan daftar kembali.']);
        }

        if (! $otpService->canResend($email, OtpService::TYPE_REGISTER, 45)) {
            return back()->withErrors(['otp' => 'Harap tunggu 45 detik sebelum meminta kode baru.']);
        }

        $code = $otpService->generate($email, OtpService::TYPE_REGISTER, $existing->payload);

        try {
            Mail::to($email)->send(new RegisterOtpMail($code));
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['otp' => 'Gagal mengirim email: '.$e->getMessage()]);
        }

        return back()->with('status', 'Kode OTP baru telah dikirimkan ke email Anda.');
    }
}
