<?php

use App\Models\Biolink;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Perawatan terjadwal (dijalankan service `scheduler` di docker-compose)
|--------------------------------------------------------------------------
*/
// Link anonim yang lewat masa berlaku + 30 hari dibuang berikut baris klik-nya.
Schedule::command('beznlink:prune-expired')->dailyAt('03:10')->withoutOverlapping();

// Token reset & batch job basi tidak menumpuk di database.
Schedule::command('auth:clear-resets')->dailyAt('03:20');
Schedule::command('queue:prune-batches --hours=48')->dailyAt('03:30');

/*
|--------------------------------------------------------------------------
| beznlink:make-admin
|--------------------------------------------------------------------------
| Fallback manual bila ADMIN_* di .env belum diisi (AdminSeeder skip):
| mengangkat user yang sudah ada menjadi admin, atau membuat akun admin baru.
| Username adalah entitas terpisah dari email dan WAJIB diisi eksplisit untuk
| akun baru (tidak pernah diturunkan dari email).
|   php artisan beznlink:make-admin user@example.com --username=nama
|   php artisan beznlink:make-admin user@example.com --username=nama --name="Nama" --password="rahasia"
| Password tidak wajib untuk user yang sudah ada; bila kosong password lama
| tetap dipertahankan. Untuk user baru, password wajib (diminta interaktif
| bila tidak lewat --password).
*/
Artisan::command('beznlink:make-admin {email} {--name=} {--username=} {--password=}', function (string $email) {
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

        $username = $this->option('username');

        if (! $username) {
            $this->error('Username wajib untuk akun baru (terpisah dari email): --username=nama');

            return Command::FAILURE;
        }

        $username = strtolower(trim($username));

        if (! preg_match('/^[a-z0-9_.]+$/', $username) || mb_strlen($username) < 3 || mb_strlen($username) > 100) {
            $this->error('Username tidak valid — 3-100 karakter: huruf, angka, titik, atau underscore.');

            return Command::FAILURE;
        }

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
            $user->biolink()->create(['display_name' => $name]);
        }

        $this->info("Akun admin baru dibuat: {$email} (username: {$username}).");
    }

    return Command::SUCCESS;
})->purpose('Angkat user menjadi admin atau buat akun admin baru (fallback tanpa env)');

/*
|--------------------------------------------------------------------------
| beznlink:cleanup-orphaned-biolinks
|--------------------------------------------------------------------------
| Buang biolink yang user-nya sudah tidak ada (akun dihapus tapi biolink
| tertinggal karena FK cascade hilang di database legacy / migrasi SQLite).
| Ini yang membuat username "terpakai" padahal akunnya sudah dihapus.
|   php artisan beznlink:cleanup-orphaned-biolinks
|   php artisan beznlink:cleanup-orphaned-biolinks --dry-run
*/
Artisan::command('beznlink:cleanup-orphaned-biolinks {--dry-run : tampilkan saja tanpa menghapus}', function () {
    $orphans = Biolink::query()
        ->leftJoin('users', 'biolinks.user_id', '=', 'users.id')
        ->whereNull('users.id')
        ->select('biolinks.*')
        ->get();

    if ($orphans->isEmpty()) {
        $this->info('Tidak ada biolink yatim. Semua username sudah aman.');

        return Command::SUCCESS;
    }

    $this->info("Ditemukan {$orphans->count()} biolink yatim (user-nya sudah dihapus).");

    foreach ($orphans as $biolink) {
        $this->line("  - biolink {$biolink->id} (user_id: {$biolink->user_id})");
    }

    if ($this->option('dry-run')) {
        $this->comment('Dry-run: tidak ada yang dihapus. Hapus --dry-run untuk membersihkan.');

        return Command::SUCCESS;
    }

    $deleted = Biolink::whereIn('id', $orphans->pluck('id'))->delete();

    $this->info("{$deleted} biolink yatim dihapus — username-nya bebas dipakai lagi.");

    return Command::SUCCESS;
})->purpose('Hapus biolink yang user-nya sudah dihapus agar username bisa dipakai lagi');
