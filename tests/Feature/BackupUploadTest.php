<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DatabaseRestoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BackupUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'username' => 'adminbackupupload']);
    }

    public function test_upload_requires_authentication(): void
    {
        $this->post(route('admin.backups.upload'), ['backup' => UploadedFile::fake()->create('x.dump.gz')])
            ->assertRedirect(route('login'));
    }

    public function test_upload_is_admin_only(): void
    {
        $user = User::factory()->create(['username' => 'notadmin']);

        $this->actingAs($user)
            ->post(route('admin.backups.upload'), ['backup' => UploadedFile::fake()->create('x.dump.gz')])
            ->assertForbidden();
    }

    public function test_web_upload_rejects_non_gz_format(): void
    {
        $file = UploadedFile::fake()->createWithContent('backup.dump', 'PGDMPzefolink');
        $path = storage_path('app/backups/backup.dump');

        $this->actingAs($this->admin())
            ->post(route('admin.backups.upload'), ['backup' => $file])
            ->assertSessionHasErrors('backup');

        $this->assertFileDoesNotExist($path);
    }

    public function test_web_upload_rejects_invalid_dump_content(): void
    {
        $file = UploadedFile::fake()->createWithContent('backup.dump.gz', gzencode('ini bukan dump postgres'));

        $this->actingAs($this->admin())
            ->post(route('admin.backups.upload'), ['backup' => $file])
            ->assertSessionHas('error');

        $this->assertCount(0, glob(storage_path('app/backups/backup*.dump.gz')) ?: []);
    }

    public function test_web_upload_accepts_valid_gz_dump(): void
    {
        $name = 'uploaded-'.now()->format('Ymd-His').'.dump.gz';
        $file = UploadedFile::fake()->createWithContent($name, gzencode('PGDMP'.str_repeat('x', 512)));

        $this->actingAs($this->admin())
            ->post(route('admin.backups.upload'), ['backup' => $file])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertFileExists(storage_path('app/backups/'.$name));
        @unlink(storage_path('app/backups/'.$name));
    }

    public function test_is_valid_dump_detects_pgdmp_magic(): void
    {
        $service = new DatabaseRestoreService;

        $raw = tempnam(sys_get_temp_dir(), 'dump');
        file_put_contents($raw, 'PGDMPzefolink');
        $this->assertTrue($service->isValidDump($raw));

        $gz = tempnam(sys_get_temp_dir(), 'dump');
        file_put_contents($gz, gzencode('PGDMPzefolink'));
        $this->assertTrue($service->isValidDump($gz));

        file_put_contents($raw, '-- plain SQL dump');
        $this->assertFalse($service->isValidDump($raw));

        $this->assertFalse($service->isValidDump('/tmp/opencode/tidak-ada-file.dump'));

        @unlink($raw);
        @unlink($gz);
    }
}
