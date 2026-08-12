<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Shortlink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeoCountryTest extends TestCase
{
    use RefreshDatabase;

    private function shortlink(string $code): Shortlink
    {
        return Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/target',
            'short_code' => $code,
            'is_active' => true,
        ]);
    }

    public function test_country_is_recorded_from_the_cdn_header(): void
    {
        $this->shortlink('geo001');

        $this->withServerVariables(['HTTP_CF_IPCOUNTRY' => 'SG'])->get('/geo001')->assertOk();

        $click = Click::firstOrFail();

        $this->assertSame('SG', $click->country_code);
        $this->assertSame('Singapura', $click->country_name);
        $this->assertNull($click->city, 'Kota tidak boleh pernah disimpan.');
    }

    public function test_unknown_country_codes_are_not_recorded(): void
    {
        $this->shortlink('geo002');

        // Cloudflare sends XX when it cannot resolve the country. The IP-only
        // fallback resolves nothing for a routable address.
        $this->withServerVariables([
            'HTTP_CF_IPCOUNTRY' => 'XX',
            'REMOTE_ADDR' => '203.0.113.10',
        ])->get('/geo002')->assertOk();

        $this->assertNull(Click::firstOrFail()->country_code);
    }

    public function test_missing_header_degrades_to_no_geo_data(): void
    {
        $this->shortlink('geo003');

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])->get('/geo003')->assertOk();

        $this->assertNull(Click::firstOrFail()->country_code);
    }

    public function test_ip_address_is_still_anonymised_when_country_is_known(): void
    {
        $this->shortlink('geo004');

        $this->withServerVariables([
            'HTTP_CF_IPCOUNTRY' => 'ID',
            'REMOTE_ADDR' => '203.0.113.77',
        ])->get('/geo004')->assertOk();

        $click = Click::firstOrFail();

        $this->assertSame('Indonesia', $click->country_name);
        $this->assertStringEndsWith('.0', (string) $click->ip_address);
        $this->assertStringNotContainsString('.77', (string) $click->ip_address);
    }
}
