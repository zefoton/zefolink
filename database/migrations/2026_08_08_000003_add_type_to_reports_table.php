<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Distinguish abuse reports from bug/error reports so admin moderation and
     * the dashboard can filter them. Existing rows stay 'abuse'.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('type', 20)->default('abuse')->after('id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};
