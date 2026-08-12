<?php

namespace Tests\Feature;

use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortlinkQrListTest extends TestCase
{
    use RefreshDatabase;

    public function test_shortlink_list_renders_a_qr_code_for_each_link(): void
    {
        $user = User::factory()->create(['username' => 'pengqr']);
        Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/a',
            'short_code' => 'qrcode1',
            'qr_code' => 'data:image/svg+xml;base64,Zm9vYmFy',
        ]);

        $this->actingAs($user)
            ->get(route('shortlinks.index'))
            ->assertOk()
            ->assertSee('data:image/svg+xml;base64,Zm9vYmFy', false);
    }

    public function test_admin_shortlink_list_renders_a_qr_code_for_each_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'adminqr']);
        Shortlink::create([
            'user_id' => $admin->id,
            'original_url' => 'https://example.com/b',
            'short_code' => 'qrcode2',
            'qr_code' => 'data:image/svg+xml;base64,cXVyaXNr',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.shortlinks'))
            ->assertOk()
            ->assertSee('data:image/svg+xml;base64,cXVyaXNr', false);
    }
}
