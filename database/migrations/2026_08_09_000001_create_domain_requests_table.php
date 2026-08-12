<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domain_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('donor_name');
            $table->string('requested_host');            // e.g. links.brand.com
            $table->string('purpose')->nullable();
            $table->string('institution')->nullable();
            $table->string('target_type', 16)->default('redirect'); // biolink | redirect
            $table->string('status', 16)->default('pending');       // pending | accepted | declined | verified
            $table->boolean('tos_agreed')->default(false);
            $table->boolean('privacy_agreed')->default(false);
            $table->boolean('donation_confirmed')->default(false);
            $table->boolean('accept_notifications')->default(false);
            $table->uuid('domain_id')->nullable();
            $table->foreign('domain_id')->references('id')->on('domains')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domain_requests');
    }
};
