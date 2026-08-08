<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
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

        $user = User::create([
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        // Auto-provision a biolink; its public URL follows users.username.
        $user->biolink()->create([
            'display_name' => $validated['name'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
