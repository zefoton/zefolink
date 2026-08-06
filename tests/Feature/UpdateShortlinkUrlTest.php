<?php

namespace Tests\Feature;

use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateShortlinkUrlTest extends TestCase
{
    use RefreshDatabase;

    protected function linkFor(User $user, string $code): Shortlink
    {
        return Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/lama',
            'short_code' => $code,
        ]);
    }

    public function test_user_can_change_original_url_when_editing_shortlink(): void
    {
        $user = User::factory()->create(['username' => 'pengedit']);
        $shortlink = $this->linkFor($user, 'abc123');

        $this->actingAs($user)
            ->from(route('shortlinks.edit', $shortlink))
            ->put(route('shortlinks.update', $shortlink), [
                'original_url' => 'https://example.com/baru',
            ])
            ->assertRedirect(route('shortlinks.index'));

        $this->assertDatabaseHas('shortlinks', [
            'id' => $shortlink->id,
            'original_url' => 'https://example.com/baru',
        ]);
    }

    public function test_original_url_is_required_when_updating(): void
    {
        $user = User::factory()->create(['username' => 'pengedit2']);
        $shortlink = $this->linkFor($user, 'xyz789');

        $this->actingAs($user)
            ->from(route('shortlinks.edit', $shortlink))
            ->put(route('shortlinks.update', $shortlink), [
                'original_url' => '',
            ])
            ->assertSessionHasErrors('original_url');
    }

    public function test_edit_page_renders_editable_original_url_input(): void
    {
        $user = User::factory()->create(['username' => 'pengedit3']);
        $shortlink = $this->linkFor($user, 'def456');

        $this->actingAs($user)
            ->get(route('shortlinks.edit', $shortlink))
            ->assertOk()
            ->assertSee('name="original_url"', false)
            ->assertDontSee('tidak bisa diubah', false);
    }
}
