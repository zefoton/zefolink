<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track login activity so the admin can see who is most/least active and
     * users can see their own last sign-in. `login_count` is a lifetime tally;
     * `previous_login_at` keeps the prior timestamp so a user who just logged in
     * still sees a meaningful "last login" instead of "just now".
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
            $table->timestamp('previous_login_at')->nullable()->after('last_login_at');
            $table->unsignedInteger('login_count')->default(0)->after('previous_login_at');
            $table->string('last_login_ip', 45)->nullable()->after('login_count');

            $table->index('last_login_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['last_login_at']);
            $table->dropColumn(['last_login_at', 'previous_login_at', 'login_count', 'last_login_ip']);
        });
    }
};
