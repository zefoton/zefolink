<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateSqliteToPgsql extends Command
{
    protected $signature = 'beznlink:migrate-sqlite-to-pgsql
                            {sqlite : Path to the source .sqlite file}
                            {--truncate : Empty the destination tables first}
                            {--overwrite : Let source rows win over existing rows with the same id}
                            {--dry-run : Report what would be copied, write nothing}';

    protected $description = 'Copy data from a SQLite database file into the configured PostgreSQL connection';

    /**
     * Parent tables first — FKs are checked on insert, so order matters.
     * Runtime tables (sessions/cache/jobs) are intentionally skipped.
     */
    protected const TABLES = [
        'users',
        'domains',
        'shortlinks',
        'biolinks',
        'biolink_items',
        'clicks',
        'reports',
        'settings',
    ];

    public function handle(): int
    {
        $path = $this->argument('sqlite');

        if (! is_file($path)) {
            $this->error("File SQLite tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $target = config('database.default');

        if ($target !== 'pgsql') {
            $this->error("Koneksi default saat ini '{$target}', bukan 'pgsql'. Batalkan.");
            $this->line('Jalankan di lingkungan Docker/produksi, atau set DB_CONNECTION=pgsql.');

            return self::FAILURE;
        }

        Config::set('database.connections.sqlite_src', [
            'driver' => 'sqlite',
            'database' => $path,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]);

        $src = DB::connection('sqlite_src');
        $dry = (bool) $this->option('dry-run');

        $this->info('Sumber : '.$path);
        $this->info('Tujuan : pgsql '.config('database.connections.pgsql.host').'/'.config('database.connections.pgsql.database'));
        $this->newLine();

        if ($dry) {
            $this->warn('MODE DRY-RUN — tidak ada data yang ditulis.');
        }

        if ($this->option('truncate') && ! $dry) {
            foreach (array_reverse(self::TABLES) as $table) {
                if (Schema::hasTable($table)) {
                    DB::statement("TRUNCATE TABLE {$table} CASCADE");
                }
            }
            $this->warn('Tabel tujuan dikosongkan (--truncate).');
        }

        $summary = [];

        foreach (self::TABLES as $table) {
            if (! $this->tableExists($src, $table)) {
                $summary[] = [$table, '-', '-', 'dilewati (tidak ada di sumber)'];

                continue;
            }

            if (! Schema::hasTable($table)) {
                $summary[] = [$table, '-', '-', 'dilewati (tidak ada di tujuan)'];

                continue;
            }

            $total = (int) $src->table($table)->count();

            if ($total === 0) {
                $summary[] = [$table, 0, 0, 'kosong'];

                continue;
            }

            // Only copy columns that exist on both sides.
            $columns = array_values(array_intersect(
                Schema::getColumnListing($table),
                $this->sourceColumns($src, $table)
            ));

            if ($dry) {
                $summary[] = [$table, $total, 0, 'akan disalin ('.count($columns).' kolom)'];

                continue;
            }

            $before = (int) DB::table($table)->count();
            $overwrite = (bool) $this->option('overwrite');
            $conflicts = 0;

            $src->table($table)->orderBy('id')->chunk(500, function ($rows) use ($table, $columns, $overwrite, &$conflicts) {
                $payload = [];

                foreach ($rows as $row) {
                    $record = [];
                    foreach ($columns as $column) {
                        $record[$column] = $row->{$column} ?? null;
                    }
                    $payload[] = $record;
                }

                $ids = array_filter(array_column($payload, 'id'));
                $existing = $ids ? DB::table($table)->whereIn('id', $ids)->pluck('id')->all() : [];
                $conflicts += count($existing);

                if ($overwrite && $existing) {
                    // Source wins: replace the clashing rows entirely.
                    DB::table($table)->whereIn('id', $existing)->delete();
                }

                // Rows keep their original ids.
                DB::table($table)->insertOrIgnore($payload);
            });

            $after = (int) DB::table($table)->count();

            $status = 'selesai';
            if ($conflicts > 0) {
                $status = $overwrite
                    ? "selesai ({$conflicts} ditimpa)"
                    : "⚠ {$conflicts} id bentrok DILEWATI";
            }

            $summary[] = [$table, $total, $after - $before, $status];
        }

        $this->table(['Tabel', 'Di sumber', 'Ditambahkan', 'Status'], $summary);

        $skipped = array_filter($summary, fn ($row) => str_contains((string) $row[3], 'bentrok'));

        if ($skipped !== []) {
            $this->newLine();
            $this->warn('Sebagian baris dilewati karena id-nya sudah dipakai (biasanya hasil seeder).');
            $this->warn('Data sumber untuk baris itu TIDAK masuk — periksa manual, atau jalankan ulang');
            $this->warn('dengan --overwrite agar data dari SQLite yang dipakai.');
        }

        if (! $dry) {
            $this->resetSequences();
            $this->info('Sequence PostgreSQL disetel ulang mengikuti id tertinggi.');
        }

        $this->newLine();
        $this->info($dry ? 'Dry-run selesai.' : 'Migrasi data selesai.');

        return self::SUCCESS;
    }

    protected function tableExists($connection, string $table): bool
    {
        return (bool) $connection->selectOne(
            "select name from sqlite_master where type='table' and name = ?",
            [$table]
        );
    }

    /**
     * @return array<int, string>
     */
    protected function sourceColumns($connection, string $table): array
    {
        return array_map(
            fn ($column) => $column->name,
            $connection->select("pragma table_info({$table})")
        );
    }

    /**
     * After inserting explicit ids, the identity sequences still point at 1,
     * so the next insert would collide. Fast-forward each to MAX(id).
     */
    protected function resetSequences(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id')) {
                continue;
            }

            DB::statement("
                SELECT setval(
                    pg_get_serial_sequence('{$table}', 'id'),
                    COALESCE((SELECT MAX(id) FROM {$table}), 1),
                    (SELECT COUNT(*) > 0 FROM {$table})
                )
            ");
        }
    }
}
