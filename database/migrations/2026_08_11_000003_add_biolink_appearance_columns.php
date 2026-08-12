<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Biolink appearance overhaul (v1.4.0):
     * - `theme`: one of the preset design templates (classic/gradient/morph/nature/minimal).
     * - Color pickers instead of free-form custom CSS: background_color (already there)
     *   drives the base color; secondary_color feeds gradients/accents; button_color +
     *   button_text_color style every link/donate card; text_color drives page typography.
     * The legacy free-text `background_gradient` column is kept for data compatibility
     * but is no longer editable from the panel or applied by the renderer.
     */
    public function up(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->string('theme', 20)->default('classic')->after('buttons_align');
            $table->string('button_color', 7)->nullable()->after('theme');
            $table->string('button_text_color', 7)->nullable()->after('button_color');
            $table->string('text_color', 7)->nullable()->after('button_text_color');
            $table->string('secondary_color', 7)->nullable()->after('text_color');
        });
    }

    public function down(): void
    {
        Schema::table('biolinks', function (Blueprint $table) {
            $table->dropColumn(['theme', 'button_color', 'button_text_color', 'text_color', 'secondary_color']);
        });
    }
};