<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_successful_login_stamps_activity(): void
    {
        $user = User::factory()->create(['username' => 'pelacak']);

        $this->assertNull($user->last_login_at);
        $this->assertSame(0, $user->login_count);

        $this->post('/login', ['login' => $user->email, 'password' => 'password'])
            ->assertRedirect();

        $user->refresh();

        $this->assertNotNull($user->last_login_at);
        $this->assertSame(1, $user->login_count);
        $this->assertNull($user->previous_login_at);
    }

    public function test_a_second_login_increments_the_count_and_carries_the_previous_timestamp(): void
    {
        $user = User::factory()->create(['username' => 'duakali']);

        $this->post('/login', ['login' => $user->email, 'password' => 'password']);
        $first = $user->fresh()->last_login_at;

        $this->post('/logout');
        $this->post('/login', ['login' => $user->email, 'password' => 'password']);

        $user->refresh();

        $this->assertSame(2, $user->login_count);
        $this->assertNotNull($user->previous_login_at);
        $this->assertSame(
            $first->toDateTimeString(),
            $user->previous_login_at->toDateTimeString(),
        );
    }

    public function test_the_stored_login_ip_is_anonymized(): void
    {
        $user = User::factory()->create(['username' => 'privasi']);

        $this->post('/login', ['login' => $user->email, 'password' => 'password'], [
            'REMOTE_ADDR' => '203.0.113.45',
        ]);

        $this->assertSame('203.0.113.0', $user->fresh()->last_login_ip);
    }

    public function test_a_failed_login_does_not_stamp_activity(): void
    {
        $user = User::factory()->create(['username' => 'gagal']);

        $this->post('/login', ['login' => $user->email, 'password' => 'salah-sekali']);

        $user->refresh();

        $this->assertSame(0, $user->login_count);
        $this->assertNull($user->last_login_at);
    }

    public function test_user_sees_their_login_activity_on_the_profile_page(): void
    {
        $user = User::factory()->create(['username' => 'lihatprofil']);

        $this->post('/login', ['login' => $user->email, 'password' => 'password']);

        $this->get(route('settings.profile'))
            ->assertOk()
            ->assertSee('Aktivitas Akun')
            ->assertSee('Total login');
    }

    public function test_admin_activity_page_ranks_users_by_login_count(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bosaktivitas']);
        $sering = User::factory()->create(['username' => 'seringlogin', 'login_count' => 90, 'last_login_at' => now()]);
        $jarang = User::factory()->create(['username' => 'jaranglogin', 'login_count' => 1, 'last_login_at' => now()->subDays(60)]);
        $belum = User::factory()->create(['username' => 'belumpernah']);

        $response = $this->actingAs($admin)->get(route('admin.users.activity'))->assertOk();

        $response->assertSee('seringlogin')
            ->assertSee('jaranglogin')
            ->assertSee('belumpernah')
            ->assertSee('Paling Sering Login')
            ->assertSee('Paling Jarang Login');

        $this->assertSame('dormant', $jarang->activityStatus());
        $this->assertSame('active', $sering->activityStatus());
        $this->assertSame('never', $belum->activityStatus());
    }

    public function test_admin_user_list_can_be_sorted_by_login_count(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bossortir']);
        User::factory()->create(['username' => 'palingsering', 'login_count' => 500]);
        User::factory()->create(['username' => 'palingjarang', 'login_count' => 2]);

        $this->actingAs($admin)
            ->get(route('admin.users', ['sort' => 'most_logins']))
            ->assertOk()
            ->assertSeeInOrder(['palingsering', 'palingjarang']);

        $this->actingAs($admin)
            ->get(route('admin.users', ['sort' => 'least_logins']))
            ->assertOk()
            ->assertSeeInOrder(['palingjarang', 'palingsering']);
    }

    public function test_an_unknown_sort_value_falls_back_to_the_default(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'bosaman']);

        $this->actingAs($admin)
            ->get(route('admin.users', ['sort' => 'login_count; drop table users']))
            ->assertOk();

        $this->assertDatabaseHas('users', ['username' => 'bosaman']);
    }

    public function test_regular_users_cannot_reach_the_activity_page(): void
    {
        $user = User::factory()->create(['username' => 'bukanadmin']);

        $this->actingAs($user)->get(route('admin.users.activity'))->assertForbidden();
    }
}
