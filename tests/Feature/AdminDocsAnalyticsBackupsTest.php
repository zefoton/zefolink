<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminController;
use App\Models\Shortlink;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDocsAnalyticsBackupsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'theadmin']);
    }

    /*
    |--------------------------------------------------------------------------
    | Developer documentation
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_docs_index(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/docs')
            ->assertStatus(200)
            ->assertSee('Dokumentasi Developer');
    }

    public function test_admin_can_view_every_docs_page(): void
    {
        $slugs = array_keys(AdminController::DEV_DOCS);

        $this->actingAs($this->admin());

        foreach ($slugs as $slug) {
            $this->get('/admin/docs/'.$slug)->assertStatus(200);
        }
    }

    public function test_unknown_docs_page_returns_404(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/docs/tidak-ada')
            ->assertNotFound();
    }

    /*
    |--------------------------------------------------------------------------
    | Site analytics
    |--------------------------------------------------------------------------
    */

    public function test_public_page_visit_is_recorded_for_real_browser(): void
    {
        $this->get('/')->assertStatus(200);

        $this->assertDatabaseCount('site_visits', 1);
        $this->assertDatabaseHas('site_visits', ['path' => '/']);

        $visit = SiteVisit::first();
        $this->assertSame('desktop', $visit->device_type);
        $this->assertNotNull($visit->ip_address);
        $this->assertStringEndsWith('.0', $visit->ip_address);
    }

    public function test_bot_user_agent_is_skipped(): void
    {
        $this->get('/', ['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)']);

        $this->assertDatabaseCount('site_visits', 0);
    }

    public function test_admin_pages_are_not_tracked(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertStatus(200);

        $this->assertDatabaseCount('site_visits', 0);
    }

    public function test_admin_can_view_analytics_page(): void
    {
        $this->get('/');
        $this->get('/pricing');

        $this->actingAs($this->admin())
            ->get('/admin/analytics')
            ->assertStatus(200)
            ->assertSee('Analitik Situs')
            ->assertSee('Pengunjung Unik')
            ->assertSee('Antrean Moderasi')
            ->assertSee('Konversi');
    }

    public function test_analytics_top_creators_renders_when_shortlinks_exist(): void
    {
        // Regression: ranking creators used has('shortlinks'), which PostgreSQL
        // rejects because the withCount alias lands in HAVING. Only reproduces
        // once at least one user actually owns a shortlink.
        $creator = User::factory()->create(['username' => 'pembuatlink']);

        Shortlink::create([
            'user_id' => $creator->id,
            'original_url' => 'https://example.com/tujuan',
            'short_code' => 'kodecreator',
        ]);

        $this->actingAs($this->admin())
            ->get('/admin/analytics')
            ->assertStatus(200)
            ->assertSee('pembuatlink');
    }

    public function test_analytics_range_filter_falls_back_to_the_default_window(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/analytics?range=7')->assertStatus(200)->assertSee('7 hari');

        // Anything outside the allow-list resolves to the 30-day default.
        $this->actingAs($admin)->get('/admin/analytics?range=999')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/analytics?range=DROP TABLE')->assertStatus(200);
    }

    /*
    |--------------------------------------------------------------------------
    | Backup manager
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_backups_page(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/backups')
            ->assertStatus(200)
            ->assertSee('Backup Database');
    }

    public function test_non_admin_cannot_access_new_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/analytics')
            ->assertForbidden();

        $this->get('/admin/docs')
            ->assertForbidden();

        $this->get('/admin/backups')
            ->assertForbidden();
    }
}
