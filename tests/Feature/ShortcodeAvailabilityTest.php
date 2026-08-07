<?php

namespace Tests\Feature;

use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortcodeAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_check_reports_a_free_code_as_available(): void
    {
        $this->getJson(route('shorten.check', ['code' => 'masih-kosong']))
            ->assertOk()
            ->assertJson(['available' => true]);
    }

    public function test_public_check_reports_a_reserved_code_as_unavailable(): void
    {
        $this->getJson(route('shorten.check', ['code' => 'docs']))
            ->assertOk()
            ->assertJson(['available' => false, 'reason' => 'reserved']);
    }

    public function test_public_check_reports_a_taken_code_with_suggestions(): void
    {
        Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/ada',
            'short_code' => 'sudahada',
        ]);

        $response = $this->getJson(route('shorten.check', ['code' => 'sudahada']))
            ->assertOk()
            ->assertJson(['available' => false, 'reason' => 'taken']);

        $this->assertNotEmpty($response->json('suggestions'));
    }

    public function test_public_check_rejects_a_malformed_code(): void
    {
        $this->getJson(route('shorten.check', ['code' => 'a b!']))
            ->assertOk()
            ->assertJson(['available' => false, 'reason' => 'invalid']);
    }

    public function test_public_check_requires_no_authentication(): void
    {
        $this->assertGuest();

        $this->getJson(route('shorten.check', ['code' => 'tamu-saja']))->assertOk();
    }

    public function test_dashboard_check_matches_the_public_check(): void
    {
        $user = User::factory()->create(['username' => 'pengecek']);

        $this->actingAs($user)
            ->getJson(route('shortlinks.check', ['code' => 'terms']))
            ->assertOk()
            ->assertJson(['available' => false, 'reason' => 'reserved']);
    }

    public function test_check_route_itself_does_not_shadow_the_redirect(): void
    {
        Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/tujuan',
            'short_code' => 'normal',
        ]);

        $this->get('/normal')->assertOk();
    }
}
