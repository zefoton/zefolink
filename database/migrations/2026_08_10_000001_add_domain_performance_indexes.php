<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The shortlink redirect lookup filters by custom domain (domain_id) —
        // PostgreSQL does not auto-index FK columns, so add it explicitly.
        Schema::table('shortlinks', function (Blueprint $table) {
            $table->index('domain_id');
        });

        // Duplicate-host guard in the Req Domain flow does a lookup on this
        // column; index it for that query (app-level uniqueness is kept).
        Schema::table('domain_requests', function (Blueprint $table) {
            $table->index('requested_host');
        });
    }

    public function down(): void
    {
        Schema::table('shortlinks', function (Blueprint $table) {
            $table->dropIndex(['domain_id']);
        });

        Schema::table('domain_requests', function (Blueprint $table) {
            $table->dropIndex(['requested_host']);
        });
    }
};
