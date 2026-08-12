<?php

namespace Tests\Feature;

use App\Models\Shortlink;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnonymousTtlTest extends TestCase
{
    use RefreshDatabase;

    public function test_ttl_is_hardcoded_to_90_days_in_config(): void
    {
        $this->assertSame(90, config('shortlink.anonymous_ttl_days'));
        $this->assertSame(90, SiteSettings::anonymousTtlDays());
    }

    public function test_anonymous_shortlink_expires_after_three_months(): void
    {
        $this->post(route('shorten.store'), [
            'original_url' => 'https://example.com/artikel-panjang',
        ]);

        $link = Shortlink::first();

        $this->assertNotNull($link);
        $this->assertNotNull($link->expires_at);
        $this->assertEqualsWithDelta(
            now()->addDays(90)->timestamp,
            $link->expires_at->timestamp,
            5
        );
    }
}
