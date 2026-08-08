<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Domain;
use App\Models\Shortlink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountErasureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Build a user owning one of everything: biolink + item, shortlink, custom
     * domain, click analytics for both link types, and avatars on disk.
     *
     * @return array{0: User, 1: array<string, string>}
     */
    private function userWithEverything(string $username): array
    {
        $user = User::factory()->create([
            'username' => $username,
            'profile_image' => 'avatars/'.$username.'-user.png',
        ]);

        $biolink = $user->biolink()->create([
            'display_name' => 'Punya Saya',
            'profile_image' => 'biolink/avatars/'.$username.'-bio.png',
        ]);

        $item = $biolink->items()->create([
            'title' => 'Situs saya',
            'url' => 'https://example.com',
            'order' => 1,
        ]);

        $shortlink = Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/panjang',
            'short_code' => $username.'code',
        ]);

        $domain = Domain::create([
            'user_id' => $user->id,
            'host' => $username.'.example.com',
        ]);

        Click::create(['link_id' => $shortlink->id, 'link_type' => 'shortlink']);
        Click::create(['link_id' => $item->id, 'link_type' => 'biolink']);

        foreach ([$user->profile_image, $biolink->profile_image] as $relative) {
            $path = storage_path('app/public/'.$relative);
            if (! is_dir(dirname($path))) {
                mkdir(dirname($path), 0775, true);
            }
            file_put_contents($path, 'png');
        }

        return [$user, [
            'biolink' => $biolink->id,
            'item' => $item->id,
            'shortlink' => $shortlink->id,
            'domain' => $domain->id,
            'user_avatar' => storage_path('app/public/'.$user->profile_image),
            'biolink_avatar' => storage_path('app/public/'.$biolink->profile_image),
        ]];
    }

    private function assertEverythingGone(User $user, array $ids): void
    {
        $this->assertNull($user->fresh());
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('biolinks', ['id' => $ids['biolink']]);
        $this->assertDatabaseMissing('biolink_items', ['id' => $ids['item']]);
        $this->assertDatabaseMissing('shortlinks', ['id' => $ids['shortlink']]);
        $this->assertDatabaseMissing('domains', ['id' => $ids['domain']]);
        $this->assertDatabaseMissing('clicks', ['link_id' => $ids['shortlink']]);
        $this->assertDatabaseMissing('clicks', ['link_id' => $ids['item']]);
        $this->assertFileDoesNotExist($ids['user_avatar']);
        $this->assertFileDoesNotExist($ids['biolink_avatar']);
    }

    public function test_deleting_own_account_erases_every_trace(): void
    {
        [$user, $ids] = $this->userWithEverything('hapusdiri');

        $this->actingAs($user)
            ->delete('/profile', ['password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->assertEverythingGone($user, $ids);
    }

    public function test_admin_deleting_a_user_erases_every_trace(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'adminpenghapus']);
        [$user, $ids] = $this->userWithEverything('dihapusadmin');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user), ['reason' => 'Melanggar aturan'])
            ->assertRedirect(route('admin.users'));

        $this->assertEverythingGone($user, $ids);
    }

    public function test_erasure_keeps_other_accounts_untouched(): void
    {
        [$victim, $victimIds] = $this->userWithEverything('korban');
        [$bystander, $bystanderIds] = $this->userWithEverything('penonton');

        $this->actingAs($victim)
            ->delete('/profile', ['password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->assertEverythingGone($victim, $victimIds);

        $this->assertNotNull($bystander->fresh());
        $this->assertDatabaseHas('shortlinks', ['id' => $bystanderIds['shortlink']]);
        $this->assertDatabaseHas('clicks', ['link_id' => $bystanderIds['shortlink']]);
        $this->assertDatabaseHas('clicks', ['link_id' => $bystanderIds['item']]);
        $this->assertFileExists($bystanderIds['biolink_avatar']);
    }

    public function test_deleting_a_shortlink_also_removes_its_clicks(): void
    {
        $user = User::factory()->create(['username' => 'pemilikcode']);

        $shortlink = Shortlink::create([
            'user_id' => $user->id,
            'original_url' => 'https://example.com/x',
            'short_code' => 'buangcode',
        ]);

        Click::create(['link_id' => $shortlink->id, 'link_type' => 'shortlink']);

        $this->actingAs($user)
            ->delete(route('shortlinks.destroy', $shortlink));

        $this->assertDatabaseMissing('shortlinks', ['id' => $shortlink->id]);
        $this->assertDatabaseMissing('clicks', ['link_id' => $shortlink->id]);
    }
}
