<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The video-embed, image-gallery and product-showcase item types were
     * removed from the product. Existing items of those types are deleted so
     * they never silently degrade into plain link cards.
     */
    public function up(): void
    {
        DB::table('biolink_items')
            ->whereIn('type', ['video', 'gallery', 'product'])
            ->delete();

        Schema::table('biolinks', function (Blueprint $table) {
            $table->string('buttons_align', 10)->default('center')->after('font_family');
        });
    }

    public function down(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->dropColumn('buttons_align');
        });
    }
};
