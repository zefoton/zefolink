<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biolink_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('biolink_id');
            $table->foreign('biolink_id')->references('id')->on('biolinks')->cascadeOnDelete();
            $table->string('title');
            $table->text('url');
            $table->string('icon', 50)->nullable();
            $table->string('icon_color', 7)->default('#6366f1');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('order')->default(0);
            $table->unsignedBigInteger('click_count')->default(0);
            $table->timestamps();

            $table->index(['biolink_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biolink_items');
    }
};
