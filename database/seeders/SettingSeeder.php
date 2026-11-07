<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed only branding defaults. No domain is ever seeded — a fresh server
     * starts with an empty `domains` table and the admin adds domains from
     * /admin/domains. Until then `base_url` falls back to APP_URL.
     */
    public function run(): void
    {
        // Branding defaults (editable from /admin/settings)
        Setting::firstOrCreate(
            ['key' => 'app_name'],
            ['value' => 'mysrc.me', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'app_tagline'],
            ['value' => 'Link Shortener & Bio Link by Beznproject', 'type' => 'string']
        );
    }
}
