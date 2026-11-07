<?php

namespace Database\Seeders;

use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Local playground data — never run on a server.
     *
     * Creates a demo account with sample links and fabricated analytics so the
     * dashboard and charts have something to render. Run it explicitly:
     *
     *   php artisan db:seed --class=DemoSeeder
     *
     * No domain is created here: domains are added from /admin/domains only.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('DemoSeeder dilewati — tidak boleh jalan di production.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => 'demo@example.test'],
            [
                'name' => 'Demo mysrc.me',
                'username' => 'demo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'plan' => 'business',
            ]
        );

        $biolink = $user->biolink()->updateOrCreate([], [
            'display_name' => 'Demo mysrc.me',
            'bio' => 'Platform shortlink & biolink minimalis',
            'button_style' => 'gradient',
            'theme_mode' => 'dark',
            'background_gradient' => 'linear-gradient(135deg,#111827,#312e81)',
            'view_count' => random_int(50, 200),
        ]);

        $items = [
            ['title' => 'Website Resmi', 'url' => 'https://laravel.com', 'icon' => 'link'],
            ['title' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'instagram'],
            ['title' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'youtube'],
        ];

        foreach ($items as $order => $item) {
            $biolink->items()->updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['order' => $order, 'click_count' => random_int(5, 60)]),
            );
        }

        $samples = [
            ['original_url' => 'https://laravel.com/docs', 'short_code' => 'docs', 'custom_name' => 'Laravel Docs'],
            ['original_url' => 'https://github.com/laravel/laravel', 'short_code' => 'datajanuari', 'custom_name' => 'Kampanye Januari'],
            ['original_url' => 'https://tailwindcss.com', 'short_code' => 'tw', 'custom_name' => 'Tailwind'],
        ];

        $devices = ['desktop', 'mobile', 'mobile', 'tablet'];
        $browsers = ['Chrome', 'Safari', 'Firefox', 'Edge'];
        $oses = ['Windows', 'macOS', 'iOS', 'Android'];
        $countries = [['ID', 'Indonesia'], ['US', 'United States'], ['SG', 'Singapore'], ['JP', 'Japan']];
        $referrers = ['google.com', 'twitter.com', 'instagram.com', null];

        foreach ($samples as $i => $data) {
            $link = Shortlink::updateOrCreate(
                ['short_code' => $data['short_code']],
                array_merge($data, ['user_id' => $user->id]),
            );
            $link->regenerateQr();

            $total = 0;
            for ($d = 0; $d < 14; $d++) {
                $count = random_int(0, 12 - $i * 2);
                for ($c = 0; $c < $count; $c++) {
                    $ci = array_rand($countries);
                    Click::create([
                        'link_id' => $link->id,
                        'link_type' => 'shortlink',
                        'ip_address' => '192.168.1.0',
                        'country_code' => $countries[$ci][0],
                        'country_name' => $countries[$ci][1],
                        'city' => 'Jakarta',
                        'device_type' => $devices[array_rand($devices)],
                        'browser_name' => $browsers[array_rand($browsers)],
                        'os_name' => $oses[array_rand($oses)],
                        'referrer_domain' => $referrers[array_rand($referrers)],
                        'created_at' => Carbon::today()->subDays($d)->addHours(random_int(0, 23)),
                        'updated_at' => now(),
                    ]);
                    $total++;
                }
            }
            $link->update(['click_count' => $total]);
        }

        $this->command?->info('Data demo siap. Login: demo@example.test / password');
    }
}
