<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Domain;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'base_url'],
            ['value' => rtrim(env('SHORTLINK_BASE_URL', env('APP_URL', 'http://localhost')), '/'), 'type' => 'string']
        );

        // Seed system domains if not exists
        $primary = Domain::firstOrCreate(
            ['host' => 'beznlink.xyz', 'scheme' => 'https'],
            [
                'user_id' => null,
                'is_verified' => true,
                'is_primary' => true,
            ]
        );

        Domain::firstOrCreate(
            ['host' => 'bezn.me', 'scheme' => 'https'],
            [
                'user_id' => null,
                'is_verified' => true,
                'is_primary' => false,
            ]
        );
    }
}
