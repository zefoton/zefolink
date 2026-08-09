<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('domain_requests', function (Blueprint $table) {
            $table->string('mail_subject')->nullable();
            $table->text('mail_body')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('domain_requests', function (Blueprint $table) {
            $table->dropColumn(['mail_subject', 'mail_body']);
        });
    }
};
