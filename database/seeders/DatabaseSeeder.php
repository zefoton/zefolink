<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Default seeder — deliberately data-free.
     *
     * A fresh server must come up with an empty database: no demo users, no
     * sample links, no domains. Only branding defaults and the admin account
     * from .env are created (the same pair the Docker entrypoint runs).
     *
     * For a local playground with fake links and analytics, run the demo
     * seeder explicitly:
     *
     *   php artisan db:seed --class=DemoSeeder
     */
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
