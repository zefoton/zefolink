<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordOtpMail;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ForgotPasswordOtpController extends Controller
{
    /**
     * Display the email input view for password reset.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send 6-digit OTP code to the requested email address.
     */
    public function sendOtp(Request $request, OtpService $otpService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'cf-turnstile-response' => ['turnstile'],
        ]);

        $email = strtolower(trim((string) $request->email));
        $user = User::where('email', $email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'Alamat email tidak terdaftar di sistem kami.',
            ]);
        }

        if (! $otpService->canResend($email, OtpService::TYPE_RESET_PASSWORD, 45)) {
            throw ValidationException::withMessages([
                'email' => 'Kode OTP baru saja dikirim. Harap tunggu beberapa saat sebelum mengirim ulang.',
            ]);
        }

        $code = $otpService->generate($email, OtpService::TYPE_RESET_PASSWORD);

        try {
            Mail::to($email)->send(new ResetPasswordOtpMail($code));
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                'email' => 'Gagal mengirim email: '.$e->getMessage().'. Periksa konfigurasi mail server Anda.',
            ]);
        }

        $request->session()->put('password_reset_email', $email);

        return redirect()->route('password.reset')->with('status', 'Kode OTP 6 digit telah dikirim ke '.$email.'. Silakan periksa kotak masuk atau spam.');
    }

    /**
     * Resend a fresh OTP to the email address.
     */
    public function resend(Request $request, OtpService $otpService): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email') ?: strtolower(trim((string) $request->email));

        if (! $email || ! User::where('email', $email)->exists()) {
            return redirect()->route('password.request')->withErrors(['email' => 'Sesi telah berakhir. Silakan masukkan email Anda kembali.']);
        }

        if (! $otpService->canResend($email, OtpService::TYPE_RESET_PASSWORD, 45)) {
            return back()->withErrors(['otp' => 'Harap tunggu 45 detik sebelum meminta kode baru.']);
        }

        $code = $otpService->generate($email, OtpService::TYPE_RESET_PASSWORD);

        try {
            Mail::to($email)->send(new ResetPasswordOtpMail($code));
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['otp' => 'Gagal mengirim email: '.$e->getMessage()]);
        }

        return back()->with('status', 'Kode OTP baru telah dikirimkan ke email Anda.');
    }
}
