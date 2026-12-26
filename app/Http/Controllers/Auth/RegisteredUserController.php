<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Models\User;
use App\Services\OtpService;
use App\Support\SiteSettings;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Realtime username availability check (AJAX) — mirrors the store()
     * validation so the register form rejects taken usernames before submit.
     */
    public function checkUsername(Request $request)
    {
        $username = strtolower(trim((string) $request->string('username')));

        if (! preg_match('/^[A-Za-z0-9_.]+$/', $username) || mb_strlen($username) < 3 || mb_strlen($username) > 100) {
            return response()->json([
                'available' => false,
                'message' => 'Format salah — 3-100 karakter: huruf, angka, titik, atau underscore.',
            ]);
        }

        $taken = User::query()->whereRaw('LOWER(username) = ?', [$username])->exists();

        return response()->json([
            'available' => ! $taken,
            'message' => $taken
                ? 'Username sudah dipakai. Coba kombinasi lain.'
                : 'Username tersedia — bisa langsung dipakai.',
        ]);
    }

    /**
     * Handle an incoming registration request: validate details, generate OTP,
     * send verification email, and redirect to OTP verification screen.
     *
     * @throws ValidationException
     */
    public function store(Request $request, OtpService $otpService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[A-Za-z0-9_.]+$/', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'cf-turnstile-response' => ['turnstile'],
        ], [], [
            'name' => 'nama lengkap',
        ]);

        $username = strtolower($validated['username']);
        $email = $validated['email'];
        $hashedPassword = Hash::make($validated['password']);

        // When Email OTP verification is disabled (default), create the user immediately and log in.
        if (! SiteSettings::emailOtpEnabled()) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword,
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $user->biolink()->create([
                'display_name' => $user->name,
            ]);

            event(new Registered($user));

            Auth::login($user);
            $request->session()->regenerate();

            return redirect(route('dashboard', absolute: false))
                ->with('status', 'Pendaftaran berhasil! Selamat datang di '.SiteSettings::name().'.');
        }

        $payload = [
            'name' => $validated['name'],
            'username' => $username,
            'password' => $hashedPassword,
        ];

        $code = $otpService->generate($email, OtpService::TYPE_REGISTER, $payload);

        try {
            Mail::to($email)->send(new RegisterOtpMail($code));
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                'email' => 'Gagal mengirim email verifikasi: '.$e->getMessage().'. Periksa mail server Anda.',
            ]);
        }

        $request->session()->put('register_email', $email);

        return redirect()->route('register.verify.create')->with('status', 'Kode verifikasi 6 digit telah dikirimkan ke '.$email.'. Silakan masukkan kode OTP untuk menyelesaikan pendaftaran.');
    }
}
