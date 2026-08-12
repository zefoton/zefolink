<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove the duplicated `biolinks.username` column. `users.username` is the
     * single source of truth — the biolink page URL is built from the owner's
     * username. Existing rows are reconciled first so no page breaks.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('biolinks', 'username')) {
            return;
        }

        // Reconcile: any biolink whose owner has no username yet borrows it from
        // the legacy biolinks.username column, so dropping the column does not
        // break the biolink page URL (which is built from users.username).
        DB::statement(<<<'SQL'
            UPDATE users u
            SET username = b.username
            FROM biolinks b
            WHERE b.user_id = u.id
              AND u.username IS NULL
              AND b.username IS NOT NULL
        SQL);

        Schema::table('biolinks', function (Blueprint $table) {
            $table->dropUnique('biolinks_username_unique');
            $table->dropColumn('username');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('biolinks', 'username')) {
            return;
        }

        Schema::table('biolinks', function (Blueprint $table) {
            $table->string('username', 100)->unique()->nullable();
        });

        DB::statement(<<<'SQL'
            UPDATE biolinks b
            SET username = u.username
            FROM users u
            WHERE b.user_id = u.id
        SQL);
    }
};
