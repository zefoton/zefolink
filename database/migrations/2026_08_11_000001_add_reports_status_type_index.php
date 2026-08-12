<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // AdminNotifications counts unresolved reports grouped by type on every
        // admin page render (cached, but the cold query should still be cheap).
        Schema::table('reports', function (Blueprint $table) {
            $table->index(['status', 'type'], 'reports_status_type_index');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('reports_status_type_index');
        });
    }
};
