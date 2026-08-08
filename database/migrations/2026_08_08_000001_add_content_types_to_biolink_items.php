<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biolink_items', function (Blueprint $table) {
            $table->string('type', 20)->default('link')->after('icon_color');
            $table->jsonb('content')->nullable()->after('type');
            $table->text('url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('biolink_items', function (Blueprint $table) {
            $table->dropColumn(['type', 'content']);
            $table->text('url')->nullable(false)->change();
        });
    }
};
