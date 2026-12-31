<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait Test_manual_snapshot_preserves_empty_plugins_directoryOperation
{
    public function test_manual_snapshot_preserves_empty_plugins_directory(): void
    {
        $this->actingAsAdmin();
        $this->mockBackupService();
        \Illuminate\Support\Facades\File::deleteDirectory(config('update-manager.install_root') . '/server/plugins');
        \Illuminate\Support\Facades\File::makeDirectory(config('update-manager.install_root') . '/server/plugins', 0755, true);
        $response = $this->post('/settings/snapshots', ['label' => 'Empty plugins snapshot']);
        $response->assertRedirect('/settings?tab=system');
        $snapshot = \App\Models\SystemSnapshot::withoutGlobalScopes()->latest()->firstOrFail();
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($snapshot->snapshot_archive_path));
        $this->assertNotFalse($zip->locateName('rrrgroupcrm/server/plugins/'));
        $zip->close();
    }
}
