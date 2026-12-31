<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait Test_apply_update_creates_backup_and_preserves_protected_pathsOperation
{
    public function test_apply_update_creates_backup_and_preserves_protected_paths(): void
    {
        $this->actingAsAdmin();
        $this->mockBackupService();
        $zipPath = $this->makeReleaseZip('1.0.2', ['server/app/Existing.php' => 'new-version', 'client/resources/views/example.blade.php' => 'hello', 'server/plugins/hello-world/plugin.json' => '{"name":"Bundled"}', 'server/storage/should-not-copy.txt' => 'do-not-copy']);
        $this->post('/settings/updates/upload', ['release_zip' => $this->uploadedZip($zipPath)]);
        $prepared = \App\Models\SystemUpdate::withoutGlobalScopes()->latest()->firstOrFail();
        $response = $this->post("/settings/updates/{$prepared->id}/apply");
        $response->assertRedirect('/settings?tab=system');
        $prepared->refresh();
        $this->assertSame('applied', $prepared->status);
        $this->assertSame('backup-test.sql.gz', $prepared->backup_filename);
        $this->assertNotNull($prepared->snapshot_archive_path);
        $this->assertNotNull($prepared->snapshot_manifest_path);
        $this->assertNotNull($prepared->snapshot_created_at);
        $this->assertFileExists($prepared->snapshot_archive_path);
        $this->assertFileExists($prepared->snapshot_manifest_path);
        $this->assertStringContainsString('APP_NAME=RRRGroupCRM', \Illuminate\Support\Facades\File::get(config('update-manager.install_root') . '/.env'));
        $this->assertSame('keep-me', \Illuminate\Support\Facades\File::get(config('update-manager.install_root') . '/server/storage/app/public/data.txt'));
        $this->assertFileExists(config('update-manager.install_root') . '/server/plugins/custom-plugin/plugin.json');
        $this->assertFileDoesNotExist(config('update-manager.install_root') . '/server/plugins/hello-world/plugin.json');
        $this->assertSame('1.0.2', trim(\Illuminate\Support\Facades\File::get(config('update-manager.install_root') . '/VERSION')));
        $this->assertSame('new-version', \Illuminate\Support\Facades\File::get(config('update-manager.install_root') . '/server/app/Existing.php'));
        $this->assertFileExists(config('update-manager.install_root') . '/client/resources/views/example.blade.php');
        $this->assertFileDoesNotExist(config('update-manager.install_root') . '/server/storage/should-not-copy.txt');
    }
}
