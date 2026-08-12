<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiolinkRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function user(): User
    {
        $user = User::factory()->create(['username' => 'rapi']);
        $user->biolink()->create([
            'display_name' => 'Rapi Tester',
        ]);

        return $user;
    }

    public function test_social_items_render_in_one_row_above_the_cards(): void
    {
        $user = $this->user();
        $user->biolink->items()->create([
            'title' => 'Link Utama',
            'type' => 'link',
            'url' => 'https://example.com',
            'order' => 0,
        ]);
        $user->biolink->items()->create([
            'title' => 'Instagram',
            'type' => 'social',
            'url' => 'https://instagram.com/rapi',
            'content' => ['platform' => 'instagram'],
            'order' => 1,
        ]);
        $user->biolink->items()->create([
            'title' => 'TikTok',
            'type' => 'social',
            'url' => 'https://tiktok.com/@rapi',
            'content' => ['platform' => 'tiktok'],
            'order' => 2,
        ]);

        $response = $this->get(route('biolink.public', 'rapi'))->assertOk();
        $content = $response->getContent();

        $this->assertSame(1, $this->countIn($content, 'flex flex-wrap justify-center gap-2.5'));
        $this->assertSame(1, $this->countIn($content, 'Instagram'));
        $this->assertSame(1, $this->countIn($content, 'TikTok'));
        $this->assertLessThan(
            strpos($content, 'Link Utama'),
            strpos($content, 'flex flex-wrap justify-center gap-2.5')
        );
    }

    public function test_retired_item_types_are_not_rendered(): void
    {
        $user = $this->user();
        $user->biolink->items()->create([
            'title' => 'Video Lama',
            'type' => 'video',
            'url' => 'https://www.youtube.com/watch?v=abc123',
            'order' => 0,
        ]);
        $user->biolink->items()->create([
            'title' => 'Link Aktif',
            'type' => 'link',
            'url' => 'https://example.com',
            'order' => 1,
        ]);

        $response = $this->get(route('biolink.public', 'rapi'))->assertOk();

        $response->assertSee('Link Aktif');
        $response->assertDontSee('Video Lama');
        $this->assertSame(0, $this->countIn($response->getContent(), 'youtube.com/embed'));
    }

    public function test_default_alignment_is_centered(): void
    {
        $this->user();

        $this->get(route('biolink.public', 'rapi'))
            ->assertOk()
            ->assertSee('items-center text-center', false);
    }

    public function test_link_card_uses_normalized_border_height(): void
    {
        $user = $this->user();
        $user->biolink->items()->create([
            'title' => 'Link Solid',
            'type' => 'link',
            'url' => 'https://example.com',
            'order' => 0,
        ]);

        $response = $this->get(route('biolink.public', 'rapi'))
            ->assertOk();

        $response->assertSee('border-2', false);
        $response->assertSee('px-5', false);
        $response->assertSee('py-3.5', false);
    }

    protected function countIn(string $haystack, string $needle): int
    {
        return substr_count($haystack, $needle);
    }
}
