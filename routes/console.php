<?php

use App\Models\ActivityLog;
use App\Models\Biolink;
use App\Models\LoginLog;
use App\Models\SiteVisit;
use App\Models\User;
use App\Services\DatabaseRestoreService;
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
| mail:test / zefolink:test-mail
|--------------------------------------------------------------------------
| Menguji konektivitas mail server (SMTP / Brevo / Mailgun / dsb.)
|   php artisan mail:test target@example.com
*/
Artisan::command('mail:test {email}', function (string $email) {
    $this->info("Mengirim email uji coba ke {$email} via driver '".config('mail.default')."'...");
    try {
        \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\TestEmailMail('CLI Tester'));
        $this->info("✓ Sukses: Email berhasil dikirim ke {$email}!");
        return Command::SUCCESS;
    } catch (\Throwable $e) {
        $this->error("✗ Gagal: " . $e->getMessage());
        return Command::FAILURE;
    }
})->purpose('Uji coba pengiriman email dari server ke alamat tujuan');

Artisan::command('zefolink:test-mail {email}', function (string $email) {
    return $this->call('mail:test', ['email' => $email]);
})->purpose('Alias untuk mail:test');

/*
|--------------------------------------------------------------------------
| Perawatan terjadwal (dijalankan service `scheduler` di docker-compose)
|--------------------------------------------------------------------------
*/
// Link anonim yang lewat masa berlaku + 30 hari dibuang berikut baris klik-nya.
Schedule::command('zefolink:prune-expired')->dailyAt('03:10')->withoutOverlapping();

// Token reset & batch job basi tidak menumpuk di database.
Schedule::command('auth:clear-resets')->dailyAt('03:20');
Schedule::command('queue:prune-batches --hours=48')->dailyAt('03:30');

/*
|--------------------------------------------------------------------------
| zefolink:prune-logs
|--------------------------------------------------------------------------
| Log punya masa simpan tetap: 14 hari (2 minggu). Setiap hari pukul 03:40
| baris login_logs, activity_logs, dan site_visits yang lebih
| tua dari 14 hari dihapus, begitu juga file laravel-YYYY-MM-DD.log yang
| usianya lebih dari 14 hari. User/admin tidak perlu membersihkan manual —
| ini yang tertulis di keterangan halaman log.
|   php artisan zefolink:prune-logs --dry-run
*/
Schedule::command('zefolink:prune-logs')->dailyAt('03:40')->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| zefolink:make-admin
|--------------------------------------------------------------------------
| Fallback manual bila ADMIN_* di .env belum diisi (AdminSeeder skip):
| mengangkat user yang sudah ada menjadi admin, atau membuat akun admin baru.
| Username adalah entitas terpisah dari email dan WAJIB diisi eksplisit untuk
| akun baru (tidak pernah diturunkan dari email).
|   php artisan zefolink:make-admin user@example.com --username=nama
|   php artisan zefolink:make-admin user@example.com --username=nama --name="Nama" --password="rahasia"
| Password tidak wajib untuk user yang sudah ada; bila kosong password lama
| tetap dipertahankan. Untuk user baru, password wajib (diminta interaktif
| bila tidak lewat --password).
*/
Artisan::command('zefolink:make-admin {email} {--name=} {--username=} {--password=}', function (string $email) {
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
| zefolink:cleanup-orphaned-biolinks
|--------------------------------------------------------------------------
| Buang biolink yang user-nya sudah tidak ada (akun dihapus tapi biolink
| tertinggal karena FK cascade hilang di database legacy / migrasi SQLite).
| Ini yang membuat username "terpakai" padahal akunnya sudah dihapus.
|   php artisan zefolink:cleanup-orphaned-biolinks
|   php artisan zefolink:cleanup-orphaned-biolinks --dry-run
*/
Artisan::command('zefolink:prune-logs {--dry-run : tampilkan saja tanpa menghapus}', function () {
    $cutoff = now()->subDays(14);
    $dryRun = $this->option('dry-run');

    $targets = [
        'login_logs' => LoginLog::where('created_at', '<', $cutoff),
        'activity_logs' => ActivityLog::where('created_at', '<', $cutoff),
        'site_visits' => SiteVisit::where('created_at', '<', $cutoff),
    ];

    foreach ($targets as $table => $query) {
        $count = (clone $query)->count();

        if ($count === 0) {
            continue;
        }

        if ($dryRun) {
            $this->line("  {$table}: {$count} baris akan dihapus");

            continue;
        }

        $deleted = $query->delete();
        $this->info("{$table}: {$deleted} baris lebih tua dari 14 hari dihapus.");
    }

    // Daily Laravel log files older than the retention window.
    $files = array_filter(glob(storage_path('logs/laravel-*.log')) ?: [], function (string $file) use ($cutoff) {
        return filemtime($file) < $cutoff->getTimestamp();
    });

    foreach ($files as $file) {
        if ($dryRun) {
            $this->line('  '.basename($file).' akan dihapus');

            continue;
        }

        @unlink($file);
        $this->info(basename($file).' dihapus.');
    }

    if ($dryRun) {
        $this->comment('Dry-run: tidak ada yang dihapus. Hapus --dry-run untuk membersihkan.');
    }

    $this->info('Prune log selesai.');

    return Command::SUCCESS;
})->purpose('Hapus semua log (login, aktivitas, kunjungan, file) lebih tua dari 14 hari');

Artisan::command('zefolink:cleanup-orphaned-biolinks {--dry-run : tampilkan saja tanpa menghapus}', function () {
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

/*
|--------------------------------------------------------------------------
| zefolink:restore
|--------------------------------------------------------------------------
| Pulihkan database dari dump Zefolink (format custom pg_dump "PGDMP").
| Berbeda dengan upload web yang dibatasi .gz, perintah CLI ini menerima
| SEMUA nama file (.dump, .dump.gz, atau nama lain) selama isinya benar-benar
| dump database Zefolink yang valid. File diverifikasi via magic bytes PGDMP
| (setelah membuka gzip bila perlu) sebelum restore dijalankan.
|   php artisan zefolink:restore backups/zefolink-20260806-020000.dump.gz
|   php artisan zefolink:restore /tmp/bebas.dump --yes
*/
Artisan::command('zefolink:restore {file : path file dump (.dump / .dump.gz / format lain)} {--yes : langsung tanpa konfirmasi}', function (string $file) {
    $path = realpath($file) ?: $file;

    if (! is_file($path)) {
        $this->error("File tidak ditemukan: {$file}");

        return Command::FAILURE;
    }

    $service = new DatabaseRestoreService;

    if (! $service->isValidDump($path)) {
        $this->error('File bukan dump database Zefolink yang valid (format custom pg_dump "PGDMP").');

        return Command::FAILURE;
    }

    $size = number_format(filesize($path) / 1024, 1);

    if (! $this->option('yes')
        && ! $this->confirm("Pulihkan database dari {$file} ({$size} KB)? Seluruh data saat ini akan DIGANTI. Backup pengaman dibuat otomatis.")) {
        $this->info('Dibatalkan.');

        return Command::SUCCESS;
    }

    $this->line('Memulihkan… (bisa memakan waktu beberapa menit)');

    $error = $service->restore($path);

    if ($error !== null) {
        $this->error($error);

        return Command::FAILURE;
    }

    $this->info("Database berhasil dipulihkan dari {$file}. Backup pengaman tersimpan sebelum restore.");

    return Command::SUCCESS;
})->purpose('Pulihkan database dari dump Zefolink (format custom pg_dump)');
