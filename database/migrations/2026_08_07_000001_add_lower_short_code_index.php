<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Redirects resolve with `WHERE LOWER(short_code) = ?`, which cannot use
     * the plain unique index and degrades to a sequential scan as the table
     * grows. A functional index on lower(short_code) keeps the hot path O(1).
     */
    public function up(): void
    {
        DB::statement('CREATE INDEX IF NOT EXISTS shortlinks_lower_short_code_index ON shortlinks (LOWER(short_code))');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS shortlinks_lower_short_code_index');
    }
};
