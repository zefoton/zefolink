<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BiolinkContentTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function biolinkUser(): User
    {
        $user = User::factory()->create(['username' => 'konten']);
        $user->biolink()->create([
            'username' => 'konten',
            'display_name' => 'Konten Tester',
            'button_style' => 'solid',
            'theme_mode' => 'dark',
        ]);

        return $user;
    }

    public function test_store_creates_a_social_item_with_content(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)->post(route('biolink.items.store'), [
            'title' => 'Instagram',
            'type' => 'social',
            'platform' => 'instagram',
            'url' => 'https://instagram.com/konten',
        ])->assertRedirect();

        $this->assertDatabaseHas('biolink_items', [
            'title' => 'Instagram',
            'type' => 'social',
            'url' => 'https://instagram.com/konten',
        ]);

        $item = $user->biolink->items()->first();
        $this->assertSame(['platform' => 'instagram'], $item->content);
    }

    public function test_store_creates_a_contact_item(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)->post(route('biolink.items.store'), [
            'title' => 'Hubungi',
            'type' => 'contact',
            'contact_email' => 'halo@example.com',
            'contact_whatsapp' => '6281234567890',
        ])->assertRedirect();

        $contact = $user->biolink->items()->first();
        $this->assertSame('halo@example.com', $contact->content['email']);
        $this->assertSame('6281234567890', $contact->content['whatsapp']);
    }

    public function test_update_item_preserves_type_and_content(): void
    {
        $user = $this->biolinkUser();
        $item = $user->biolink->items()->create([
            'title' => 'Link lama',
            'type' => 'link',
            'url' => 'https://example.com',
            'order' => 1,
        ]);

        $this->actingAs($user)->put(route('biolink.items.update', $item), [
            'title' => 'Link baru',
            'type' => 'link',
            'url' => 'https://example.org',
        ])->assertRedirect();

        $item->refresh();
        $this->assertSame('Link baru', $item->title);
        $this->assertSame('https://example.org', $item->url);
    }

    public function test_type_label_and_icon_are_localised(): void
    {
        $user = $this->biolinkUser();
        $link = $user->biolink->items()->create(['title' => 'L', 'type' => 'link', 'url' => 'https://a.com', 'order' => 1]);
        $donate = $user->biolink->items()->create(['title' => 'D', 'type' => 'donate', 'url' => 'https://teer.id/beznproject', 'order' => 2]);

        $this->assertSame('Link', $link->typeLabel());
        $this->assertSame('Donasi', $donate->typeLabel());
        $this->assertSame('heart', $donate->typeIcon());
    }

    public function test_reorder_persists_arbitrary_uuids(): void
    {
        $user = $this->biolinkUser();
        $a = $user->biolink->items()->create(['title' => 'A', 'type' => 'link', 'url' => 'https://a.com', 'order' => 0]);
        $b = $user->biolink->items()->create(['title' => 'B', 'type' => 'link', 'url' => 'https://b.com', 'order' => 1]);

        $this->actingAs($user)
            ->post(route('biolink.reorder'), ['order' => [$b->id, $a->id]])
            ->assertJson(['ok' => true]);

        $this->assertSame(1, $user->biolink->items()->find($a->id)->order);
        $this->assertSame(0, $user->biolink->items()->find($b->id)->order);
    }

    public function test_invalid_type_falls_back_to_link(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)->post(route('biolink.items.store'), [
            'title' => 'Aman',
            'type' => 'hacker',
            'url' => 'https://example.com',
        ])->assertRedirect();

        $this->assertSame('link', $user->biolink->items()->first()->type);
    }

    public function test_retired_types_fall_back_to_link(): void
    {
        $user = $this->biolinkUser();

        foreach (['video', 'gallery', 'product'] as $type) {
            $this->actingAs($user)->post(route('biolink.items.store'), [
                'title' => ucfirst($type),
                'type' => $type,
                'url' => 'https://example.com',
            ])->assertRedirect();
        }

        $this->assertSame(
            ['link', 'link', 'link'],
            $user->biolink->items()->orderBy('order')->pluck('type')->all()
        );
    }

    public function test_buttons_align_can_be_saved(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)->put(route('biolink.update'), [
            'display_name' => 'Konten Tester',
            'background_color' => '#ffffff',
            'button_style' => 'solid',
            'theme_mode' => 'dark',
            'buttons_align' => 'left',
        ])->assertRedirect();

        $this->assertSame('left', $user->biolink->fresh()->buttons_align);
    }

    public function test_buttons_align_rejects_unknown_values(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)
            ->from(route('biolink.edit'))
            ->put(route('biolink.update'), [
                'display_name' => 'Konten Tester',
                'background_color' => '#ffffff',
                'button_style' => 'solid',
                'theme_mode' => 'dark',
                'buttons_align' => 'right',
            ])
            ->assertSessionHasErrors('buttons_align');
    }

    public function test_items_require_auth(): void
    {
        $this->post(route('biolink.items.store'), ['title' => 'x', 'type' => 'link', 'url' => 'https://a.com'])
            ->assertRedirect(route('login'));
    }

    public function test_user_cannot_edit_another_users_item(): void
    {
        $owner = $this->biolinkUser();
        $item = $owner->biolink->items()->create(['title' => 'Milik owner', 'type' => 'link', 'url' => 'https://a.com', 'order' => 1]);

        $other = User::factory()->create(['username' => 'lain']);
        $other->biolink()->create(['username' => 'lain', 'button_style' => 'solid', 'theme_mode' => 'light']);

        $this->actingAs($other)
            ->put(route('biolink.items.update', $item), ['title' => 'Bajak', 'type' => 'link', 'url' => 'https://evil.com'])
            ->assertForbidden();
    }
}
