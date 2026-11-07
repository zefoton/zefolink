<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Remove custom domain support:
     * - Drop domain_requests table
     * - Drop custom_domain from biolinks
     * - Remove user-owned custom domains from domains table and drop user_id & target_type
     */
    public function up(): void
    {
        // Drop domain_requests table
        Schema::dropIfExists('domain_requests');

        // Clean up biolinks.custom_domain
        if (Schema::hasColumn('biolinks', 'custom_domain')) {
            Schema::table('biolinks', function (Blueprint $table) {
                $table->dropColumn('custom_domain');
            });
        }

        // Clean up domains: remove user custom domains, keep only system domains
        if (Schema::hasTable('domains')) {
            // Delete user-owned domains if any
            DB::table('domains')->whereNotNull('user_id')->delete();

            Schema::table('domains', function (Blueprint $table) {
                if (Schema::hasColumn('domains', 'user_id')) {
                    $table->dropForeign(['user_id']);
                    $table->dropColumn('user_id');
                }
                if (Schema::hasColumn('domains', 'target_type')) {
                    $table->dropColumn('target_type');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Custom domains are permanently removed.
    }
};
