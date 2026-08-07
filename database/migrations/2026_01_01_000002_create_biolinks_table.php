<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biolinks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->string('username', 100)->unique();
            $table->string('display_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('background_color', 7)->default('#ffffff');
            $table->text('background_gradient')->nullable();
            $table->string('background_image')->nullable();
            $table->enum('button_style', ['solid', 'outline', 'gradient', 'rounded'])->default('solid');
            $table->enum('theme_mode', ['light', 'dark'])->default('light');
            $table->string('custom_domain')->nullable();
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biolinks');
    }
};
