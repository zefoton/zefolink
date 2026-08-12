<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clicks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('link_id');
            $table->enum('link_type', ['shortlink', 'biolink'])->default('shortlink');
            $table->string('ip_address', 45)->nullable();
            $table->string('country_code', 2)->nullable();
            $table->string('country_name', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->enum('device_type', ['desktop', 'mobile', 'tablet'])->default('desktop');
            $table->string('browser_name', 50)->nullable();
            $table->string('browser_version', 20)->nullable();
            $table->string('os_name', 50)->nullable();
            $table->string('os_version', 20)->nullable();
            $table->text('referrer_url')->nullable();
            $table->string('referrer_domain')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['link_id', 'link_type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clicks');
    }
};
