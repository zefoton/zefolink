<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Domain;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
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

        // Sync base_url setting with primary domain
        Setting::updateOrCreate(
            ['key' => 'base_url'],
            ['value' => $primary->baseUrl(), 'type' => 'string']
        );
    }
}
