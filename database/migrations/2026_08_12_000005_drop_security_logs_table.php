<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * The in-app "WAF-style" security log was removed (v1.4.2): real WAF
 * handling is left to the reverse proxy / edge layer. The table was only
 * ever created in the ephemeral feature branch and on production — drop it
 * everywhere. Safe on databases that never had the table (dropIfExists).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('security_logs');
    }

    public function down(): void
    {
        // Not restored — the feature is gone for good.
    }
};
