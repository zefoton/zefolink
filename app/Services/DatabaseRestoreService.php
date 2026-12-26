<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

/**
 * Restore the Zefolink PostgreSQL database from a pg_dump custom-format dump.
 *
 * Shared by the admin panel (/admin/backups) and the `zefolink:restore`
 * console command so the flow is identical everywhere:
 *
 *   1. a safety dump of the current state is created first (reversible),
 *   2. gzipped dumps are transparently decompressed to a temp file,
 *   3. `pg_restore --clean --if-exists` replaces the data,
 *   4. Laravel caches are cleared.
 */
class DatabaseRestoreService
{
    protected function config(): array
    {
        return config('database.connections.pgsql');
    }

    protected function backupDir(): string
    {
        $dir = storage_path('app/backups');

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        return $dir;
    }

    protected function isGzipped(string $path): bool
    {
        $head = @file_get_contents($path, false, null, 0, 2);

        return $head === "\x1f\x8b";
    }

    /**
     * Whether the file is a genuine Zefolink/PostgreSQL dump. A pg_dump
     * custom-format archive always starts with the "PGDMP" magic bytes — also
     * after the gzip layer is peeled off for compressed dumps. Anything else
     * (plain SQL, arbitrary uploads, wrong database dumps) is rejected.
     */
    public function isValidDump(string $path): bool
    {
        if (! is_file($path)) {
            return false;
        }

        if ($this->isGzipped($path)) {
            $in = @gzopen($path, 'rb');

            if ($in === false) {
                return false;
            }

            $magic = (string) gzread($in, 5);
            gzclose($in);
        } else {
            $in = @fopen($path, 'rb');

            if ($in === false) {
                return false;
            }

            $magic = (string) fread($in, 5);
            fclose($in);
        }

        return $magic === 'PGDMP';
    }

    /**
     * Restore the database from the given dump. Returns null on success, or an
     * error message on failure. Never throws.
     */
    public function restore(string $path): ?string
    {
        $cfg = $this->config();
        $env = array_merge($_ENV, ['PGPASSWORD' => $cfg['password']]);

        $safety = new Process([
            'pg_dump', '--format=custom', '--no-owner', '--no-privileges',
            '-h', $cfg['host'], '-U', $cfg['username'],
            '-f', $this->backupDir().'/pre-restore-'.date('Ymd-His').'.dump', $cfg['database'],
        ], null, $env, null, 300);
        $safety->run();

        if (! $safety->isSuccessful()) {
            return 'Backup pengaman sebelum restore gagal: '.Str::limit($safety->getErrorOutput(), 300);
        }

        $restoreFile = $path;
        $temp = null;

        if ($this->isGzipped($path)) {
            $temp = storage_path('app/backups/.restore-tmp-'.Str::random(8).'.dump');
            $in = @gzopen($path, 'rb');
            $out = @fopen($temp, 'wb');

            if ($in === false || $out === false) {
                return 'Gagal membuka file backup.';
            }

            while (($chunk = gzread($in, 8192)) !== false && $chunk !== '') {
                fwrite($out, $chunk);
            }

            gzclose($in);
            fclose($out);
            $restoreFile = $temp;
        }

        $restore = new Process([
            'pg_restore', '--clean', '--if-exists', '--no-owner', '--no-privileges',
            '-h', $cfg['host'], '-U', $cfg['username'], '-d', $cfg['database'], $restoreFile,
        ], null, $env, null, 600);
        $restore->run();

        if ($temp !== null) {
            @unlink($temp);
        }

        if (! $restore->isSuccessful()) {
            return 'Restore gagal: '.Str::limit($restore->getErrorOutput(), 300);
        }

        Artisan::call('optimize:clear');

        return null;
    }
}
