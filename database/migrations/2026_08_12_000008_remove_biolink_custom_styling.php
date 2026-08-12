<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->dropColumn('theme');
            $table->dropColumn('font_family');
            $table->dropColumn('buttons_align');
            $table->dropColumn('button_style');
            $table->dropColumn('button_color');
            $table->dropColumn('button_text_color');
            $table->dropColumn('text_color');
            $table->dropColumn('secondary_color');
        });
    }

    public function down(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->string('theme')->nullable();
            $table->string('font_family')->nullable();
            $table->string('buttons_align')->nullable();
            $table->string('button_style')->nullable();
            $table->string('button_color')->nullable();
            $table->string('button_text_color')->nullable();
            $table->string('text_color')->nullable();
            $table->string('secondary_color')->nullable();
        });
    }
};
