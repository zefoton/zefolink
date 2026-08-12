<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsExportTest extends TestCase
{
    use RefreshDatabase;

    protected function userWithLink(): array
    {
        $user = User::factory()->create(['username' => 'eksport']);
        $link = Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
            'short_code' => 'exp01',
            'is_active' => true,
        ]);

        Click::create([
            'link_id' => $link->id,
            'link_type' => 'shortlink',
            'device_type' => 'mobile',
            'browser_name' => 'Chrome',
            'os_name' => 'Android',
            'country_name' => 'Indonesia',
            'referrer_domain' => '',
        ]);

        return [$user, $link];
    }

    public function test_dashboard_csv_export_requires_auth(): void
    {
        $this->get(route('analytics.export'))->assertRedirect(route('login'));
    }

    public function test_dashboard_csv_export_returns_report(): void
    {
        [$user] = $this->userWithLink();

        $this->actingAs($user)
            ->get(route('analytics.export', ['format' => 'csv']))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->assertDownload()
            ->assertSee('Total klik')
            ->assertSee('Chrome')
            ->assertSee('Indonesia');
    }

    public function test_shortlink_csv_export_returns_report(): void
    {
        [$user, $link] = $this->userWithLink();

        $this->actingAs($user)
            ->get(route('shortlinks.export', [$link, 'format' => 'csv']))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->assertDownload()
            ->assertSee('Total klik')
            ->assertSee('Android');
    }

    public function test_shortlink_pdf_export_returns_pdf(): void
    {
        [$user, $link] = $this->userWithLink();

        $this->actingAs($user)
            ->get(route('shortlinks.export', [$link, 'format' => 'pdf']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload();
    }

    public function test_user_cannot_export_another_users_shortlink(): void
    {
        [, $link] = $this->userWithLink();
        $other = User::factory()->create(['username' => 'lain']);

        $this->actingAs($other)
            ->get(route('shortlinks.export', [$link]))
            ->assertForbidden();
    }

    public function test_biolink_pdf_export_returns_pdf(): void
    {
        $user = User::factory()->create(['username' => 'bioexp']);
        $user->biolink()->create(['username' => 'bioexp', 'button_style' => 'solid', 'theme_mode' => 'light']);
        $item = $user->biolink->items()->create(['title' => 'L', 'type' => 'link', 'url' => 'https://a.com', 'order' => 1]);
        $user->biolink->increment('view_count');

        Click::create(['link_id' => $item->id, 'link_type' => 'biolink', 'device_type' => 'desktop']);

        $this->actingAs($user)
            ->get(route('biolink.analytics.export', ['format' => 'pdf']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload();

        $this->actingAs($user)
            ->get(route('biolink.analytics.export', ['format' => 'csv']))
            ->assertOk()
            ->assertSee('Profile views');
    }
}
