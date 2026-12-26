<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed branding, repository, and Turnstile defaults for mysrc - Zefolink
     * by Zefoton Technologies. Editable from /admin/settings.
     */
    public function run(): void
    {
        Setting::firstOrCreate(
            ['key' => 'app_name'],
            ['value' => 'mysrc - Zefolink', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'app_tagline'],
            ['value' => 'Platform Shortlink & Biolink Open-Source oleh Zefoton Technologies', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'github_url'],
            ['value' => 'https://github.com/zefoton/zefolink', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'turnstile_enabled'],
            ['value' => '0', 'type' => 'boolean']
        );

        Setting::firstOrCreate(
            ['key' => 'turnstile_site_key'],
            ['value' => '', 'type' => 'string']
        );

        Setting::firstOrCreate(
            ['key' => 'email_otp_enabled'],
            ['value' => '0', 'type' => 'boolean']
        );
    }
}
