<?php

namespace Tests\Feature;

use App\Models\Shortlink;
use App\Models\User;
use App\Services\ShortcodeGenerator;
use App\Support\ReservedPaths;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReservedShortcodeTest extends TestCase
{
    use RefreshDatabase;

    public static function reservedCodeProvider(): array
    {
        return [
            'marketing page' => ['docs'],
            'pricing page' => ['pricing'],
            'contact page' => ['contact'],
            'terms page' => ['terms'],
            'privacy page' => ['privacy'],
            'report page' => ['report'],
            'home redirect' => ['home'],
            'auth page' => ['login'],
            'register page' => ['register'],
            'dashboard' => ['dashboard'],
            'admin panel' => ['admin'],
            'shorten endpoint' => ['shorten'],
            'result endpoint' => ['s'],
            'health check' => ['up'],
            'asset dir' => ['build'],
        ];
    }

    #[DataProvider('reservedCodeProvider')]
    public function test_reserved_paths_are_recognised(string $code): void
    {
        $this->assertTrue(
            ReservedPaths::contains($code),
            "'{$code}' harus masuk daftar reserved — kalau tidak, link-nya tidak akan pernah redirect."
        );
    }

    #[DataProvider('reservedCodeProvider')]
    public function test_anonymous_visitor_cannot_claim_a_reserved_code(string $code): void
    {
        $this->post(route('shorten.store'), [
            'original_url' => 'https://example.com/tujuan',
            'short_code' => $code,
        ])->assertSessionHasErrors('short_code');

        $this->assertDatabaseMissing('shortlinks', ['short_code' => $code]);
    }

    #[DataProvider('reservedCodeProvider')]
    public function test_logged_in_user_cannot_claim_a_reserved_code(string $code): void
    {
        $user = User::factory()->create(['username' => 'pemakai'.crc32($code)]);

        $this->actingAs($user)
            ->post(route('shortlinks.store'), [
                'original_url' => 'https://example.com/tujuan',
                'short_code' => $code,
            ])
            ->assertSessionHasErrors('short_code');

        $this->assertDatabaseMissing('shortlinks', ['short_code' => $code]);
    }

    public function test_reserved_check_is_case_insensitive(): void
    {
        $this->post(route('shorten.store'), [
            'original_url' => 'https://example.com/tujuan',
            'short_code' => 'DoCs',
        ])->assertSessionHasErrors('short_code');
    }

    public function test_admin_cannot_create_a_reserved_code_either(): void
    {
        $admin = User::factory()->create(['username' => 'bosadmin', 'role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.shortlinks.store'), [
                'original_url' => 'https://example.com/tujuan',
                'short_code' => 'pricing',
            ])
            ->assertSessionHasErrors('short_code');
    }

    public function test_code_already_taken_by_an_anonymous_link_is_rejected_for_logged_in_users(): void
    {
        Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/anon',
            'short_code' => 'rebutan',
            'expires_at' => now()->addDays(30),
        ]);

        $user = User::factory()->create(['username' => 'penyerobot']);

        $this->actingAs($user)
            ->post(route('shortlinks.store'), [
                'original_url' => 'https://example.com/lain',
                'short_code' => 'rebutan',
            ])
            ->assertSessionHasErrors('short_code');

        $this->assertSame(1, Shortlink::where('short_code', 'rebutan')->count());
    }

    public function test_code_already_taken_by_a_user_link_is_rejected_for_anonymous_visitors(): void
    {
        $owner = User::factory()->create(['username' => 'pemilik']);

        Shortlink::create([
            'user_id' => $owner->id,
            'original_url' => 'https://example.com/punya-user',
            'short_code' => 'diklaim',
        ]);

        $this->post(route('shorten.store'), [
            'original_url' => 'https://example.com/lain',
            'short_code' => 'diklaim',
        ])->assertSessionHasErrors('short_code');

        $this->assertSame(1, Shortlink::where('short_code', 'diklaim')->count());
    }

    public function test_a_free_code_is_still_accepted(): void
    {
        $this->post(route('shorten.store'), [
            'original_url' => 'https://example.com/tujuan',
            'short_code' => 'kode-bebas',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('shortlinks', ['short_code' => 'kode-bebas']);
    }

    public function test_generated_codes_are_never_reserved(): void
    {
        $generator = app(ShortcodeGenerator::class);

        for ($i = 0; $i < 20; $i++) {
            $this->assertFalse(ShortcodeGenerator::isReserved($generator->generate()));
        }
    }

    public function test_suggestions_skip_reserved_and_taken_codes(): void
    {
        Shortlink::create([
            'user_id' => null,
            'original_url' => 'https://example.com/satu',
            'short_code' => 'promo1',
        ]);

        $suggestions = app(ShortcodeGenerator::class)->suggestions('promo');

        $this->assertNotContains('promo1', $suggestions);

        foreach ($suggestions as $suggestion) {
            $this->assertFalse(ShortcodeGenerator::isReserved($suggestion));
        }
    }
}
