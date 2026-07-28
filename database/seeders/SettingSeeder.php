<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'base_url'],
            ['value' => rtrim(env('SHORTLINK_BASE_URL', env('APP_URL', 'http://localhost')), '/'), 'type' => 'string']
        );
    }
}
