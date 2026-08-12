<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('biolink_items')->where('type', 'donate')->delete();
    }

    public function down(): void
    {
    }
};
