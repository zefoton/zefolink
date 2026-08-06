<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Shortlink;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Guards the driver-specific SQL in AnalyticsService (date/hour extraction).
 * Runs against PostgreSQL (the only supported database).
 */
class AnalyticsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AnalyticsService $analytics;

    protected Shortlink $link;

    protected function setUp(): void
    {
        parent::setUp();

        $this->analytics = new AnalyticsService;

        $user = User::factory()->create();
        $this->link = Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com',
            'short_code' => 'stat01',
            'is_active' => true,
        ]);
    }

    protected function click(Carbon $at, array $attributes = []): void
    {
        // created_at is not fillable, so set the timestamps explicitly.
        $click = new Click(array_merge([
            'link_id' => $this->link->id,
            'link_type' => 'shortlink',
        ], $attributes));

        $click->created_at = $at;
        $click->updated_at = $at;
        $click->save();
    }

    public function test_summary_counts_by_period(): void
    {
        $this->click(Carbon::today()->addHours(9));
        $this->click(Carbon::today()->addHours(10));
        $this->click(Carbon::today()->subDays(40));

        $summary = $this->analytics->summary([$this->link->id]);

        $this->assertSame(3, $summary['total']);
        $this->assertSame(2, $summary['today']);
    }

    public function test_trend_buckets_clicks_per_day(): void
    {
        // DATE() casting differs per driver — this asserts the Y-m-d keys line up.
        $this->click(Carbon::today()->addHours(8));
        $this->click(Carbon::today()->addHours(20));
        $this->click(Carbon::today()->subDays(2)->addHours(12));

        $trend = $this->analytics->trend([$this->link->id], 7);

        $this->assertCount(7, $trend['labels']);
        $this->assertCount(7, $trend['data']);
        $this->assertSame(2, $trend['data'][6], 'hari ini harus 2 klik');
        $this->assertSame(1, $trend['data'][4], 'dua hari lalu harus 1 klik');
        $this->assertSame(3, array_sum($trend['data']));
    }

    public function test_hourly_extracts_hour_of_day(): void
    {
        // EXTRACT (pgsql) vs HOUR (mysql) — PostgreSQL is the only supported driver.
        $this->click(Carbon::today()->addHours(13));
        $this->click(Carbon::today()->addHours(13)->addMinutes(30));
        $this->click(Carbon::today()->addHours(7));

        $hourly = $this->analytics->hourly([$this->link->id]);

        $this->assertCount(24, $hourly);
        $this->assertSame(2, $hourly[13]);
        $this->assertSame(1, $hourly[7]);
        $this->assertSame(0, $hourly[0]);
    }

    public function test_breakdown_groups_and_labels_unknown(): void
    {
        $this->click(Carbon::now(), ['device_type' => 'mobile', 'country_name' => 'Indonesia']);
        $this->click(Carbon::now(), ['device_type' => 'mobile', 'country_name' => 'Indonesia']);
        $this->click(Carbon::now(), ['device_type' => 'mobile', 'country_name' => 'Singapore']);
        $this->click(Carbon::now(), ['device_type' => 'desktop', 'country_name' => '']);

        $devices = $this->analytics->breakdown([$this->link->id], 'device_type');

        $this->assertSame('mobile', $devices->first()->label);
        $this->assertSame(3, (int) $devices->first()->total);

        // Empty strings collapse into 'Unknown' via COALESCE/NULLIF.
        $countries = $this->analytics->breakdown([$this->link->id], 'country_name');
        $this->assertSame('Indonesia', $countries->first()->label);
        $this->assertTrue($countries->contains(fn ($row) => $row->label === 'Unknown'));
    }

    public function test_breakdown_rejects_unknown_column(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->analytics->breakdown([$this->link->id], 'password');
    }
}
