<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->string('font_family', 50)->default('sans')->after('theme_mode');
        });
    }

    public function down(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->dropColumn('font_family');
        });
    }
};
