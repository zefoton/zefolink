<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Ad;
use App\Models\LoginLog;
use App\Models\Shortlink;
use App\Models\SiteVisit;
use App\Models\User;
use App\Support\LogInspector;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LogsAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SiteSettings::flush();
    }

    protected function linkFor(User $user, string $code): Shortlink
    {
        return Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/tujuan',
            'short_code' => $code,
        ]);
    }

    public function test_admin_logs_page_lists_all_four_tabs(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'logbanyak']);

        $this->actingAs($admin)
            ->get(route('admin.logs'))
            ->assertOk()
            ->assertSee('Error')
            ->assertSee('Sistem')
            ->assertSee('Login')
            ->assertSee('Aktivitas')
            ->assertDontSee('Keamanan')
            ->assertSee('14 hari');
    }

    public function test_logs_page_ignores_range_parameter_and_locks_14_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'logrange']);

        $this->actingAs($admin)
            ->get(route('admin.logs', ['range' => 90]))
            ->assertOk()
            ->assertSee('Hanya 2 minggu (14 hari) terakhir yang ditampilkan')
            ->assertDontSee('Rentang:')
            ->assertDontSee('90 hari');
    }

    public function test_admin_can_download_log_file_per_tab(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'logunduh']);

        foreach (['error', 'system', 'login', 'activity'] as $type) {
            $this->actingAs($admin)
                ->get(route('admin.logs.download', ['type' => $type]))
                ->assertOk()
                ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
                ->assertHeader('Content-Disposition', 'attachment; filename="beznlink-'.$type.'-'.now()->format('Y-m-d-Hi').'.log"');
        }
    }

    public function test_admin_log_download_rejects_invalid_type(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'logunduh2']);

        $this->actingAs($admin)
            ->get(route('admin.logs.download', ['type' => 'security']))
            ->assertNotFound();
    }

    public function test_prune_logs_deletes_rows_older_than_two_weeks(): void
    {
        $user = User::factory()->create(['username' => 'pruner']);
        $old = now()->subDays(15);
        $recent = now()->subDay();

        $this->touchCreatedAt(LoginLog::create(['user_id' => $user->id, 'email' => 'a@b.c']), $old);
        $this->touchCreatedAt(LoginLog::create(['user_id' => $user->id, 'email' => 'a@b.c']), $recent);
        $this->touchCreatedAt(ActivityLog::create(['user_id' => $user->id, 'action' => 'x.lama']), $old);
        $this->touchCreatedAt(ActivityLog::create(['user_id' => $user->id, 'action' => 'x.baru']), $recent);
        $this->touchCreatedAt(SiteVisit::create(['path' => '/lama']), $old);
        $this->touchCreatedAt(SiteVisit::create(['path' => '/baru']), $recent);

        $this->artisan('beznlink:prune-logs')->assertSuccessful();

        $this->assertSame(1, LoginLog::count());
        $this->assertSame(1, ActivityLog::count());
        $this->assertSame(1, SiteVisit::count());

        $this->assertDatabaseHas('login_logs', ['id' => LoginLog::first()->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'x.baru']);
        $this->assertDatabaseMissing('activity_logs', ['action' => 'x.lama']);
    }

    protected function touchCreatedAt($model, Carbon $at): void
    {
        $model->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
    }

    public function test_prune_logs_deletes_old_log_files_and_keeps_fresh_ones(): void
    {
        $dir = storage_path('logs');
        $old = $dir.'/laravel-zzz-prune-old.log';
        $fresh = $dir.'/laravel-zzz-prune-fresh.log';
        file_put_contents($old, '[2020-01-01 00:00:00] production.ERROR: lama');
        file_put_contents($fresh, '[2020-01-01 00:00:00] production.ERROR: baru');
        touch($old, now()->subDays(15)->getTimestamp());
        touch($fresh, now()->getTimestamp());

        $this->artisan('beznlink:prune-logs')->assertSuccessful();

        $this->assertFileDoesNotExist($old);
        $this->assertFileExists($fresh);

        @unlink($fresh);
    }

    public function test_log_inspector_extracts_exception_message_from_json_context(): void
    {
        $dir = sys_get_temp_dir().'/beznlink-log-test-'.uniqid();
        mkdir($dir);

        $content = "[2026-08-12 04:10:51] production.ERROR: {\"exception\":\"[object] (Illuminate\\\\View\\\\ViewException(code: 0): Cannot end a section without first starting one. (View: /errors/405.blade.php) at /vendor/manageslayouts.php:94)\"}\n"
            ."[2026-08-12 04:10:52] production.ERROR: error kedua\n";

        file_put_contents($dir.'/laravel-2026-08-12.log', $content);

        try {
            $entries = LogInspector::errors(now()->subDays(30), 50, $dir);

            $this->assertCount(2, $entries);
            $this->assertStringContainsString(
                'Cannot end a section without first starting one',
                $entries[1]['message'],
            );
            $this->assertStringContainsString('405.blade.php', $entries[1]['message']);
            $this->assertSame('error kedua', $entries[0]['message']);
            $this->assertSame(2, LogInspector::errorCount(now()->subDays(30), $dir));
        } finally {
            @unlink($dir.'/laravel-2026-08-12.log');
            @rmdir($dir);
        }
    }

    public function test_405_error_page_renders_without_section_error(): void
    {
        $html = view('errors.405')->render();

        $this->assertStringContainsString('405', $html);
    }

    public function test_splash_ad_renders_only_when_set(): void
    {
        $user = User::factory()->create(['username' => 'splashads']);
        $this->linkFor($user, 'iklan1');

        $response = $this->get('/iklan1')->assertOk();
        $response->assertDontSee('<ins class="adsbygoogle">', false);

        $ad = Ad::create(['script' => '<ins class="adsbygoogle">Iklan Test</ins>', 'is_active' => true]);

        $this->get('/iklan1')
            ->assertOk()
            ->assertSee('<ins class="adsbygoogle">Iklan Test</ins>', false)
            ->assertSee('Iklan');

        $ad->refresh();
        $this->assertSame(1, $ad->impressions);

        // Iklan tidak tampil di halaman non-splash.
        $this->get('/')->assertDontSee('Iklan Test');
    }

    public function test_admin_can_save_splash_ad_code_setting(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bosiklan']);

        $this->actingAs($admin)
            ->post(route('admin.ads.update'), [
                'script' => '<div>ADS</div>',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('<div>ADS</div>', Ad::first()->script);
    }

    public function test_domain_page_shows_the_real_username(): void
    {
        $user = User::factory()->create(['username' => 'namaku01']);

        $this->actingAs($user)
            ->get(route('user-domains.index'))
            ->assertOk()
            // The view renders the @ as the HTML entity &#64; (a raw @ would be
            // swallowed by Blade as a directive escape), so match the entity.
            ->assertSee('/&#64;namaku01', false)
            ->assertDontSee('auth()->user()->username')
            ->assertDontSee('@{{');
    }
}
