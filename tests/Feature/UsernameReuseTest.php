<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UsernameReuseTest extends TestCase
{
    use RefreshDatabase;

    public function test_username_is_available_after_user_deletes_own_account(): void
    {
        $user = User::factory()->create(['username' => 'dicobaLagi']);
        $user->biolink()->create(['display_name' => 'Dicoba']);

        $this->actingAs($user)
            ->delete('/profile', ['password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->assertNull($user->fresh());
        $this->assertDatabaseMissing('users', ['username' => 'dicobaLagi']);

        $this->post('/register', [
            'name' => 'User Baru',
            'username' => 'dicobaLagi',
            'email' => 'baru@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('register.verify.create', absolute: false))
          ->assertSessionHasNoErrors();
    }

    public function test_username_is_available_after_admin_deletes_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'adminhapus']);
        $user = User::factory()->create(['username' => 'userhapus']);
        $user->biolink()->create(['display_name' => 'User Hapus']);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user), ['reason' => 'Testing cleanup'])
            ->assertRedirect(route('admin.users'));

        $this->assertNull($user->fresh());
        $this->assertDatabaseMissing('users', ['username' => 'userhapus']);

        Auth::logout();

        $this->post('/register', [
            'name' => 'User Baru',
            'username' => 'userhapus',
            'email' => 'baru@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('register.verify.create', absolute: false))
          ->assertSessionHasNoErrors();
    }

    /**
     * Simulate a legacy DB where the FK cascade is missing: delete the user row
     * but leave its biolink behind. The dropped constraint is restored by the
     * test transaction rollback.
     */
    private function orphanBiolink(User $user): void
    {
        DB::statement('ALTER TABLE biolinks DROP CONSTRAINT biolinks_user_id_foreign');
        DB::table('users')->where('id', $user->id)->delete();
    }

    public function test_orphaned_biolink_can_be_cleaned_by_command(): void
    {
        $user = User::factory()->create(['username' => 'yatim']);
        $biolink = $user->biolink()->create(['display_name' => 'Yatim']);

        $this->orphanBiolink($user);

        $this->assertDatabaseHas('biolinks', ['id' => $biolink->id]);

        $this->artisan('beznlink:cleanup-orphaned-biolinks')
            ->expectsOutputToContain($biolink->id)
            ->assertExitCode(0);

        $this->assertDatabaseMissing('biolinks', ['id' => $biolink->id]);
    }

    public function test_orphaned_biolink_command_dry_run_does_not_delete(): void
    {
        $user = User::factory()->create(['username' => 'yatim2']);
        $biolink = $user->biolink()->create(['display_name' => 'Yatim']);

        $this->orphanBiolink($user);

        $this->assertDatabaseHas('biolinks', ['id' => $biolink->id]);

        $this->artisan('beznlink:cleanup-orphaned-biolinks', ['--dry-run' => true])
            ->assertExitCode(0);

        $this->assertDatabaseHas('biolinks', ['id' => $biolink->id]);
    }

    public function test_username_check_reports_taken_username(): void
    {
        User::factory()->create(['username' => 'terpakai']);

        $this->getJson(route('username.check', ['username' => 'terpakai']))
            ->assertOk()
            ->assertJson(['available' => false]);
    }

    public function test_biolink_page_follows_the_account_username(): void
    {
        $user = User::factory()->create(['username' => 'pemilik']);
        $biolink = $user->biolink()->create(['display_name' => 'Pemilik']);

        $this->assertSame('pemilik', $biolink->username);

        $this->get('/@pemilik')->assertOk();
    }

    public function test_username_check_is_case_insensitive(): void
    {
        User::factory()->create(['username' => 'CampurKata']);

        $this->getJson(route('username.check', ['username' => 'campurkata']))
            ->assertOk()
            ->assertJson(['available' => false]);
    }

    public function test_username_check_returns_available_for_new_username(): void
    {
        $this->getJson(route('username.check', ['username' => 'bebas']))
            ->assertOk()
            ->assertJson(['available' => true]);
    }

    public function test_username_check_rejects_invalid_format(): void
    {
        $this->getJson(route('username.check', ['username' => 'ab!']))
            ->assertOk()
            ->assertJson(['available' => false]);
    }
}
