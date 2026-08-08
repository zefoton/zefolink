<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('path', 255);
            $table->string('referrer_domain', 190)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('device_type', ['desktop', 'mobile', 'tablet'])->default('desktop');
            $table->string('browser_name', 50)->nullable();
            $table->string('browser_version', 20)->nullable();
            $table->string('os_name', 50)->nullable();
            $table->string('os_version', 20)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['path', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
