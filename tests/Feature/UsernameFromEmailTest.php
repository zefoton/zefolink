<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Env;
use Tests\TestCase;

class UsernameFromEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'bosadmin']);
    }

    public function test_admin_store_user_requires_an_explicit_username(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'User Baru',
                'email' => 'baru@example.com',
                'username' => '',
                'password' => 'rahasia123',
                'role' => 'user',
            ])
            ->assertSessionHasErrors('username');

        $this->assertDatabaseMissing('users', ['email' => 'baru@example.com']);
    }

    public function test_admin_store_user_uses_the_explicit_username_not_the_email(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => 'User Baru',
                'email' => 'baru@example.com',
                'username' => 'pilihanku',
                'password' => 'rahasia123',
                'role' => 'user',
            ])
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'baru@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('pilihanku', $user->username);
        $this->assertNotSame('baru', $user->username);
    }

    public function test_admin_update_user_requires_an_explicit_username(): void
    {
        $user = User::factory()->create(['username' => 'lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'email' => $user->email,
                'username' => '',
                'role' => 'user',
            ])
            ->assertSessionHasErrors('username');

        $this->assertSame('lama', $user->fresh()->username);
    }

    public function test_make_admin_requires_username_for_a_new_account(): void
    {
        $this->artisan('beznlink:make-admin', [
            'email' => 'bos@example.com',
            '--password' => 'rahasia123',
        ])
            ->expectsOutputToContain('Username wajib')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'bos@example.com']);
    }

    public function test_make_admin_creates_new_account_with_the_explicit_username(): void
    {
        $this->artisan('beznlink:make-admin', [
            'email' => 'bos@example.com',
            '--username' => 'boskuh',
            '--password' => 'rahasia123',
        ])->assertExitCode(0);

        $user = User::where('email', 'bos@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('boskuh', $user->username);
        $this->assertSame('boskuh', $user->biolink->username);
    }

    public function test_make_admin_promotes_existing_user_without_touching_username(): void
    {
        $user = User::factory()->create(['username' => 'siadmin']);

        $this->artisan('beznlink:make-admin', ['email' => $user->email])
            ->assertExitCode(0);

        $this->assertSame('siadmin', $user->fresh()->username);
        $this->assertSame('admin', $user->fresh()->role);
    }

    public function test_admin_seeder_does_not_derive_username_from_email(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@test.local')->first();

        $this->assertNotNull($admin);
        $this->assertNull($admin->username);
        $this->assertNull($admin->biolink);
    }

    public function test_admin_seeder_uses_explicit_admin_username(): void
    {
        Env::getRepository()->set('ADMIN_USERNAME', 'bosadmin');

        try {
            $this->seed(AdminSeeder::class);

            $admin = User::where('email', 'admin@test.local')->first();

            $this->assertNotNull($admin);
            $this->assertSame('bosadmin', $admin->username);
            $this->assertSame('bosadmin', $admin->biolink->username);
        } finally {
            Env::getRepository()->clear('ADMIN_USERNAME');
        }
    }
}
