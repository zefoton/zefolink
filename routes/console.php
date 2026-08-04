<?php

use App\Models\Biolink;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| beznlink:make-admin
|--------------------------------------------------------------------------
| Fallback manual bila ADMIN_* di .env belum diisi (AdminSeeder skip):
| mengangkat user yang sudah ada menjadi admin, atau membuat akun admin baru.
|   php artisan beznlink:make-admin user@example.com
|   php artisan beznlink:make-admin user@example.com --name="Nama" --password="rahasia"
| Password tidak wajib untuk user yang sudah ada; bila kosong password lama
| tetap dipertahankan. Untuk user baru, password wajib (diminta interaktif
| bila tidak lewat --password).
*/
Artisan::command('beznlink:make-admin {email} {--name=} {--password=}', function (string $email) {
    $email = strtolower(trim($email));

    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error("Email tidak valid: {$email}");

        return Command::FAILURE;
    }

    $name = $this->option('name') ?: 'Admin';
    $password = $this->option('password');

    $user = User::where('email', $email)->first();

    if ($user) {
        $attributes = ['role' => 'admin'];
        if ($this->option('name')) {
            $attributes['name'] = $name;
        }
        if ($password) {
            $attributes['password'] = Hash::make($password);
        }
        $user->update($attributes);
        $this->info("User {$email} diangkat menjadi admin.");
    } else {
        if (! $password) {
            $password = $this->secret('Password untuk akun admin baru:');
        }
        if (! $password) {
            $this->error('Password wajib untuk akun baru.');

            return Command::FAILURE;
        }

        $username = preg_replace('/[^a-z0-9_.]/', '', explode('@', $email)[0]) ?: 'admin';
        $base = $username;
        $suffix = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base.$suffix++;
        }

        $user = User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        if (! $user->biolink) {
            $user->biolink()->create(['username' => $username, 'display_name' => $name]);
        }

        $this->info("Akun admin baru dibuat: {$email} (username: {$username}).");
    }

    return Command::SUCCESS;
})->purpose('Angkat user menjadi admin atau buat akun admin baru (fallback tanpa env)');
