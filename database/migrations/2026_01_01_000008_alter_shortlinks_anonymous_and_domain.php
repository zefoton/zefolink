<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shortlinks', function (Blueprint $table) {
            // Allow anonymous (not-logged-in) visitors to own no user.
            $table->foreignId('user_id')->nullable()->change();

            // Optional custom domain the link is served from.
            $table->foreignId('domain_id')->nullable()->after('user_id')
                ->constrained()->nullOnDelete();

            // Anonymised creator IP, used only for light anti-abuse throttling.
            $table->string('creator_ip', 45)->nullable()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('shortlinks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('domain_id');
            $table->dropColumn('creator_ip');
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
