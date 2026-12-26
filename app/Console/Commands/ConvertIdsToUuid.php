<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Convert legacy bigint primary keys to UUIDs in place, preserving all data.
 *
 * Historical versions of Zefolink used auto-increment integer primary keys.
 * This command rewrites every application table to UUID PKs and rewrites the
 * foreign-key columns of dependent tables to match, then restores the FK
 * constraints. It is idempotent: when the primary keys are already UUIDs it
 * reports nothing to do and exits. Run with --dry-run to preview.
 *
 * The conversion runs in global phases instead of per-table, because child
 * columns must be backfilled against the parent's old integer id while it still
 * exists:
 *
 *   1. Drop incoming FK constraints.
 *   2. Add `id_new uuid` to every parent and backfill with gen_random_uuid().
 *   3. Backfill every child FK column (join on the old integer ids).
 *   4. Rewrite the polymorphic clicks.link_id (references shortlinks OR
 *      biolink_items, selected by link_type) and drop dangling rows.
 *   5. Drop the legacy child columns and rename their uuid twins.
 *   6. Swap every parent PK: drop `id`, rename `id_new` → `id`, re-add PK.
 *   7. Restore FK constraints, nullability and lookup indexes.
 */
class ConvertIdsToUuid extends Command
{
    protected $signature = 'zefolink:convert-ids-to-uuid {--dry-run : Show what would change without touching the database}';

    protected $description = 'Convert all app primary keys from bigint to UUID, preserving data';

    /**
     * Parent tables and the child columns that reference them. Each child is a
     * hard FK constraint (fk name + on-delete action to restore). The
     * polymorphic `clicks.link_id` is handled separately in its own phase.
     *
     * @var array<string, array{children: array<int, array{
     *   table: string, column: string, fk?: string, on_delete?: string
     * }>}>
     */
    protected const TABLES = [
        'shortlinks' => ['children' => []],
        'biolink_items' => ['children' => []],
        'clicks' => ['children' => []],
        'settings' => ['children' => []],
        'reports' => ['children' => []],
        'biolinks' => [
            'children' => [
                ['table' => 'biolink_items', 'column' => 'biolink_id', 'fk' => 'biolink_items_biolink_id_foreign', 'on_delete' => 'CASCADE'],
            ],
        ],
        'domains' => [
            'children' => [
                ['table' => 'shortlinks', 'column' => 'domain_id', 'fk' => 'shortlinks_domain_id_foreign', 'on_delete' => 'SET NULL'],
            ],
        ],
        'users' => [
            'children' => [
                ['table' => 'shortlinks', 'column' => 'user_id', 'fk' => 'shortlinks_user_id_foreign', 'on_delete' => 'CASCADE'],
                ['table' => 'biolinks', 'column' => 'user_id', 'fk' => 'biolinks_user_id_foreign', 'on_delete' => 'CASCADE'],
                ['table' => 'reports', 'column' => 'user_id', 'fk' => 'reports_user_id_foreign', 'on_delete' => 'SET NULL'],
                ['table' => 'domains', 'column' => 'user_id', 'fk' => 'domains_user_id_foreign', 'on_delete' => 'CASCADE'],
                ['table' => 'sessions', 'column' => 'user_id', 'fk' => ''],
            ],
        ],
    ];

    /**
     * Indexes to recreate after a child FK column is rewritten (the old column
     * index is dropped along with the column). Matches the fresh migrations.
     *
     * @var array<int, string>
     */
    protected const INDEXES = [
        'CREATE INDEX IF NOT EXISTS shortlinks_user_id_index ON shortlinks (user_id)',
        'CREATE INDEX IF NOT EXISTS shortlinks_created_at_index ON shortlinks (created_at)',
        'CREATE INDEX IF NOT EXISTS biolinks_user_id_index ON biolinks (user_id)',
        'CREATE INDEX IF NOT EXISTS biolink_items_biolink_id_order_index ON biolink_items (biolink_id, "order")',
        'CREATE INDEX IF NOT EXISTS clicks_link_id_link_type_index ON clicks (link_id, link_type)',
        'CREATE INDEX IF NOT EXISTS clicks_created_at_index ON clicks (created_at)',
        'CREATE INDEX IF NOT EXISTS reports_status_index ON reports (status)',
        'CREATE INDEX IF NOT EXISTS domains_user_id_index ON domains (user_id)',
    ];

    public function handle(): int
    {
        if (! $this->isLegacy()) {
            $this->info('Semua primary key sudah UUID — tidak ada yang perlu dikonversi.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->warn('Mode dry-run: tidak ada perubahan. Tabel berikut akan dikonversi dari bigint ke uuid:');
            $this->line(' - '.implode("\n - ", array_keys(static::TABLES)));

            return self::SUCCESS;
        }

        if (! $this->confirm('Konversi primary key ke UUID akan mengubah semua tabel aplikasi. Lanjutkan?')) {
            return self::SUCCESS;
        }

        if (! $this->confirm('Pastikan sudah backup (./backup.sh). Benar-benar lanjut?')) {
            return self::SUCCESS;
        }

        // Capture original nullability before any column is dropped.
        $notNull = $this->notNullColumns();

        DB::transaction(function () use ($notNull): void {
            $parents = array_keys(static::TABLES);

            $this->dropForeignKeyConstraints($parents);
            $this->prepareUuidColumns($parents);
            $this->backfillChildColumns($parents);
            $dangling = $this->rewriteClicksLinkId();
            $this->swapChildColumns($parents);
            $this->swapPrimaryKeys($parents);
            $this->restoreForeignKeyConstraints($parents);

            foreach ($notNull as $column) {
                DB::statement("ALTER TABLE {$column['table']} ALTER COLUMN {$column['column']} SET NOT NULL");
            }

            foreach (static::INDEXES as $index) {
                DB::statement($index);
            }

            if ($dangling > 0) {
                $this->warn("{$dangling} klik mengarah ke tautan yang sudah dihapus dan tidak lagi memiliki pemilik — dihapus.");
            }
        });

        $this->info('Konversi selesai: semua primary key sekarang UUID dan foreign key sudah diperbarui.');

        return self::SUCCESS;
    }

    /**
     * Whether the users table still uses bigint primary keys.
     */
    protected function isLegacy(): bool
    {
        $type = DB::selectOne(
            "SELECT data_type FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'users' AND column_name = 'id'"
        );

        return $type === null || strtolower($type->data_type) !== 'uuid';
    }

    /**
     * @param  array<int, string>  $parents
     */
    protected function dropForeignKeyConstraints(array $parents): void
    {
        foreach ($parents as $parent) {
            foreach (static::TABLES[$parent]['children'] as $child) {
                if (! empty($child['fk'])) {
                    DB::statement("ALTER TABLE {$child['table']} DROP CONSTRAINT IF EXISTS {$child['fk']}");
                }
            }
        }
    }

    /**
     * Add `id_new uuid` to every parent, backfilled with a stable per-row UUID.
     *
     * @param  array<int, string>  $parents
     */
    protected function prepareUuidColumns(array $parents): void
    {
        foreach ($parents as $parent) {
            $this->info("Menyiapkan UUID untuk {$parent}…");
            DB::statement("ALTER TABLE {$parent} ADD COLUMN id_new uuid");
            DB::statement("UPDATE {$parent} SET id_new = gen_random_uuid()");
        }
    }

    /**
     * Backfill every child FK column by joining on the old integer ids, which
     * are still in place at this point.
     *
     * @param  array<int, string>  $parents
     */
    protected function backfillChildColumns(array $parents): void
    {
        foreach ($parents as $parent) {
            foreach (static::TABLES[$parent]['children'] as $child) {
                $childTable = $child['table'];
                $new = $child['column'].'_new';

                DB::statement("ALTER TABLE {$childTable} ADD COLUMN {$new} uuid");
                DB::statement(
                    "UPDATE {$childTable} SET {$new} = p.id_new FROM {$parent} p WHERE {$childTable}.{$child['column']}::text = p.id::text"
                );
            }
        }
    }

    /**
     * Rewrite the polymorphic clicks.link_id in one pass. Clicks whose target
     * no longer exists (deleted links) are dropped, since their link_id can
     * never point anywhere again.
     */
    protected function rewriteClicksLinkId(): int
    {
        $this->info('Mengonversi clicks.link_id (polimorfik)…');

        DB::statement('ALTER TABLE clicks ADD COLUMN link_id_new uuid');

        DB::statement(
            "UPDATE clicks c SET link_id_new = s.id_new FROM shortlinks s WHERE c.link_id::text = s.id::text AND c.link_type = 'shortlink'"
        );
        DB::statement(
            "UPDATE clicks c SET link_id_new = bi.id_new FROM biolink_items bi WHERE c.link_id::text = bi.id::text AND c.link_type = 'biolink'"
        );

        $dangling = DB::selectOne('SELECT count(*) AS total FROM clicks WHERE link_id_new IS NULL')->total;

        DB::statement('DELETE FROM clicks WHERE link_id_new IS NULL');
        DB::statement('ALTER TABLE clicks DROP COLUMN link_id');
        DB::statement('ALTER TABLE clicks RENAME COLUMN link_id_new TO link_id');

        return (int) $dangling;
    }

    /**
     * Drop every legacy child FK column and rename its uuid twin.
     *
     * @param  array<int, string>  $parents
     */
    protected function swapChildColumns(array $parents): void
    {
        foreach ($parents as $parent) {
            foreach (static::TABLES[$parent]['children'] as $child) {
                $column = $child['column'];

                DB::statement("ALTER TABLE {$child['table']} DROP COLUMN {$column}");
                DB::statement("ALTER TABLE {$child['table']} RENAME COLUMN {$column}_new TO {$column}");
            }
        }
    }

    /**
     * @param  array<int, string>  $parents
     */
    protected function swapPrimaryKeys(array $parents): void
    {
        foreach ($parents as $parent) {
            $this->info("Mengonversi primary key {$parent}…");
            DB::statement("ALTER TABLE {$parent} DROP CONSTRAINT {$parent}_pkey");
            DB::statement("ALTER TABLE {$parent} DROP COLUMN id");
            DB::statement("ALTER TABLE {$parent} RENAME COLUMN id_new TO id");
            DB::statement("ALTER TABLE {$parent} ADD PRIMARY KEY (id)");
        }
    }

    /**
     * @param  array<int, string>  $parents
     */
    protected function restoreForeignKeyConstraints(array $parents): void
    {
        foreach ($parents as $parent) {
            foreach (static::TABLES[$parent]['children'] as $child) {
                if (empty($child['fk'])) {
                    continue;
                }

                DB::statement(
                    "ALTER TABLE {$child['table']} ADD CONSTRAINT {$child['fk']} FOREIGN KEY ({$child['column']}) REFERENCES {$parent}(id) ON DELETE {$child['on_delete']}"
                );
            }
        }
    }

    /**
     * FK columns that are NOT NULL in the legacy schema, captured before any
     * column is dropped so the original nullability is preserved.
     *
     * @return array<int, array{table: string, column: string}>
     */
    protected function notNullColumns(): array
    {
        $columns = [['table' => 'clicks', 'column' => 'link_id']];

        foreach (static::TABLES as $definition) {
            foreach ($definition['children'] as $child) {
                if ($this->columnIsNotNull($child['table'], $child['column'])) {
                    $columns[] = ['table' => $child['table'], 'column' => $child['column']];
                }
            }
        }

        return $columns;
    }

    protected function columnIsNotNull(string $table, string $column): bool
    {
        $row = DB::selectOne(
            'SELECT is_nullable FROM information_schema.columns WHERE table_schema = ? AND table_name = ? AND column_name = ?',
            ['public', $table, $column]
        );

        return $row !== null && strtolower($row->is_nullable) === 'no';
    }
}
