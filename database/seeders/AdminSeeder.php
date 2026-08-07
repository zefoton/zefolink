<?php

namespace Database\Seeders;

use App\Models\Biolink;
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
     *   ADMIN_PASSWORD=<strong password>
     *
     * The seeder is idempotent — it updates the existing user with that email
     * instead of creating duplicates. It is invoked by start.sh and the Docker
     * entrypoint, so a fresh server gets an admin simply from .env values.
     */
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Admin');
        $email = env('ADMIN_EMAIL', 'admin@beznproject.com');
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            $this->command?->warn('ADMIN_PASSWORD kosong di .env — akun admin tidak dibuat.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => 'admin',
                'password' => Hash::make($password),
            ]
        );

        // Ensure a biolink exists for the admin (bio pages are created from the
        // username, mirroring what registration does for regular users). An
        // existing biolink keeps its username so restarts never rename the
        // public bio URL when the admin email changes.
        if (! $user->biolink()->exists()) {
            $user->biolink()->create([
                'username' => $this->uniqueBiolinkUsername(strtolower(explode('@', $email)[0])),
                'display_name' => $name,
            ]);
        } else {
            $user->biolink()->update(['display_name' => $name]);
        }

        $this->command?->info("Admin akun siap: {$email}");
    }

    protected function uniqueBiolinkUsername(string $preferred): string
    {
        $candidate = preg_replace('/[^a-z0-9_.]/', '', $preferred) ?: 'admin';
        $suffix = 1;

        while (Biolink::where('username', $candidate)->exists()) {
            $candidate = preg_replace('/[^a-z0-9_.]/', '', $preferred).$suffix++;
        }

        return $candidate;
    }
}
