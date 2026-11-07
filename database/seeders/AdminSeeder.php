<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create (or update) the initial admin account from environment variables:
     *
     *   ADMIN_NAME=Admin
     *   ADMIN_EMAIL=admin@example.com
     *   ADMIN_USERNAME=admin          (opsional — username eksplisit, tidak
     *                                  pernah diturunkan dari email)
     *   ADMIN_PASSWORD=<strong password>
     *
     * The seeder is idempotent — it updates the existing user with that email
     * instead of creating duplicates. It is invoked by start.sh and the Docker
     * entrypoint, so a fresh server gets an admin simply from .env values.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Admin');
        $email = env('ADMIN_EMAIL', 'admin@mysrc.me');
        $password = env('ADMIN_PASSWORD', 'admin123');
        $username = env('ADMIN_USERNAME');

        if (empty($password)) {
            $this->command?->warn('ADMIN_PASSWORD kosong di .env — akun admin tidak dibuat.');

            return;
        }

        $user = User::where('email', $email)
            ->when($username, fn ($q) => $q->orWhere('username', $username))
            ->first();

        if (! $user) {
            $attributes = [
                'name' => $name,
                'email' => $email,
                'role' => 'admin',
                'password' => Hash::make($password),
            ];

            if ($username) {
                $attributes['username'] = $this->uniqueUsername($username);
            }

            $user = User::create($attributes);
        } else {
            $user->update([
                'name' => $name,
                'email' => $email,
                'username' => $username ?: $user->username,
                'role' => 'admin',
                'password' => Hash::make($password),
            ]);
        }

        // Biolink dibuat hanya bila admin punya username — URL-nya mengikuti
        // users.username. Admin tanpa ADMIN_USERNAME tidak punya biolink.
        if ($user->username) {
            $user->biolink()->updateOrCreate([], ['display_name' => $name]);
        }

        $this->command?->info("Admin akun siap: {$email}");
    }

    /**
     * Resolve a username that is unique on `users` (case-insensitive),
     * mirroring the registration rules.
     */
    protected function uniqueUsername(string $preferred): string
    {
        $base = preg_replace('/[^a-z0-9_.]/', '', strtolower($preferred)) ?: 'admin';
        $candidate = $base;
        $suffix = 1;

        while (User::whereRaw('LOWER(username) = ?', [$candidate])->exists()) {
            $candidate = $base.$suffix++;
        }

        return $candidate;
    }
}
