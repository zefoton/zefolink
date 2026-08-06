<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Domain;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        // Seed system domains if not exists. bezn.me is the primary (public)
        // domain; beznlink.xyz remains available as a secondary system domain.
        $primary = Domain::firstOrCreate(
            ['host' => 'bezn.me', 'scheme' => 'https'],
            [
                'user_id' => null,
                'is_verified' => true,
                'is_primary' => true,
            ]
        );

        Domain::firstOrCreate(
            ['host' => 'beznlink.xyz', 'scheme' => 'https'],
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

        // Branding defaults (editable from /admin/settings)
        Setting::firstOrCreate(
            ['key' => 'app_name'],
            ['value' => 'BeznLink', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'app_tagline'],
            ['value' => 'Shortlink & Biolink minimalis', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'anonymous_ttl_days'],
            ['value' => (int) config('shortlink.anonymous_ttl_days', 90), 'type' => 'integer']
        );
    }
}
