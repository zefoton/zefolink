<?php

namespace Database\Seeders;

use App\Models\Biolink;
use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use App\Services\QRCodeGenerator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $qr = app(QRCodeGenerator::class);

        // Admin account
        User::updateOrCreate(
            ['email' => 'nafiurohman@beznproject.com'],
            [
                'name' => 'Nafi Urohman',
                'username' => 'nafiurohman',
                'password' => Hash::make('Napik.565'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'plan' => 'business',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'demo@bezn.me'],
            [
                'name' => 'Demo BeznLink',
                'username' => 'demo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user',
                'plan' => 'business',
            ]
        );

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
            $link->update(['qr_code' => $qr->dataUri($link->shortUrl())]);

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

        // Example anonymous link (no owner) that auto-expires.
        $anon = Shortlink::updateOrCreate(
            ['short_code' => 'anon'],
            [
                'user_id' => null,
                'original_url' => 'https://example.com/dibuat-tanpa-login',
                'custom_name' => 'Contoh link anonim',
                'expires_at' => now()->addDays((int) config('shortlink.anonymous_ttl_days', 90)),
                'creator_ip' => '192.168.1.0',
            ]
        );
        $anon->update(['qr_code' => $qr->dataUri($anon->shortUrl())]);

        // Example verified custom domain for the demo (business) user.
        \App\Models\Domain::updateOrCreate(
            ['host' => 'links.demo.test'],
            [
                'user_id' => $user->id,
                'scheme' => 'https',
                'is_verified' => true,
                'verified_at' => now(),
            ]
        );

        $biolink = Biolink::updateOrCreate(
            ['username' => 'demo'],
            [
                'user_id' => $user->id,
                'display_name' => 'Demo BeznLink',
                'bio' => 'Platform shortlink & biolink minimalis',
                'button_style' => 'gradient',
                'theme_mode' => 'dark',
                'background_gradient' => 'linear-gradient(135deg,#111827,#312e81)',
                'view_count' => random_int(50, 200),
            ]
        );

        $items = [
            ['title' => 'Website Resmi', 'url' => 'https://laravel.com', 'icon' => 'W'],
            ['title' => 'Instagram', 'url' => 'https://instagram.com', 'icon' => 'IG'],
            ['title' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'YT'],
        ];
        foreach ($items as $order => $item) {
            $biolink->items()->updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['order' => $order, 'click_count' => random_int(5, 60)]),
            );
        }
    }
}
