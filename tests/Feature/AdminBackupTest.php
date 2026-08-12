<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_backup_download_requires_authentication(): void
    {
        $this->get(route('admin.backup'))->assertRedirect(route('login'));
    }

    public function test_backup_download_is_admin_only(): void
    {
        $user = User::factory()->create(['username' => 'bukanadmin']);

        $this->actingAs($user)
            ->get(route('admin.backup'))
            ->assertForbidden();
    }

    public function test_backup_link_appears_in_admin_sidebar(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'username' => 'adminbackup']);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Backup Database');
    }
}
