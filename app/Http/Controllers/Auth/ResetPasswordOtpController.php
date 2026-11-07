<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ResetPasswordOtpController extends Controller
{
    /**
     * Display the OTP verification and password reset view.
     */
    public function create(Request $request): View
    {
        $email = $request->session()->get('password_reset_email', $request->query('email', ''));

        return view('auth.reset-password', [
            'email' => $email,
        ]);
    }

    /**
     * Verify OTP and reset the user's password.
     */
    public function store(Request $request, OtpService $otpService): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'exists:users,email'],
            'otp' => ['required', 'string', 'min:6', 'max:10'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.min' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $email = strtolower(trim((string) $request->email));
        $otp = trim((string) $request->otp);

        $verified = $otpService->verify($email, OtpService::TYPE_RESET_PASSWORD, $otp);

        if ($verified === null) {
            throw ValidationException::withMessages([
                'otp' => 'Kode OTP tidak valid atau telah kadaluarsa. Silakan periksa kembali atau minta kode baru.',
            ]);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $request->session()->forget('password_reset_email');

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
