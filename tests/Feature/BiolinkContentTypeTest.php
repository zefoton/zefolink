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

    public function test_store_creates_a_gallery_item_with_image_list(): void
    {
        $user = $this->biolinkUser();

        $this->actingAs($user)->post(route('biolink.items.store'), [
            'title' => 'Galeri',
            'type' => 'gallery',
            'images' => ['https://example.com/a.jpg', 'https://example.com/b.jpg'],
        ])->assertRedirect();

        $item = $user->biolink->items()->first();
        $this->assertSame('gallery', $item->type);
        $this->assertCount(2, $item->content['images']);
    }

    public function test_store_creates_contact_and_product_items(): void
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

        $this->actingAs($user)->post(route('biolink.items.store'), [
            'title' => 'Produk',
            'type' => 'product',
            'url' => 'https://tokopedia.com/produk',
            'product_image' => 'https://example.com/p.jpg',
            'product_price' => 99000,
            'product_currency' => 'IDR',
        ])->assertRedirect();

        $product = $user->biolink->items()->get()->last();
        $this->assertSame('product', $product->type);
        $this->assertSame(99000, $product->content['price']);
        $this->assertSame('IDR', $product->content['currency']);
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
