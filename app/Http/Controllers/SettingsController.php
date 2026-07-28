<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function profile(Request $request)
    {
        return view('dashboard.settings.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'timezone' => ['required', 'string', 'max:64'],
        ]);

        if ($user->email !== $data['email']) {
            $user->email_verified_at = null;
        }

        $user->fill($data)->save();

        return back()->with('status', 'Profil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password diperbarui.');
    }

    public function preferences(Request $request)
    {
        return view('dashboard.settings.preferences', ['user' => $request->user()]);
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'theme_preference' => ['nullable', Rule::in(['light', 'dark', 'auto'])],
        ]);

        if ($request->filled('theme_preference')) {
            $request->user()->update(['theme_preference' => $request->input('theme_preference')]);
        }

        return back()->with('status', 'Preferensi disimpan.');
    }
}
