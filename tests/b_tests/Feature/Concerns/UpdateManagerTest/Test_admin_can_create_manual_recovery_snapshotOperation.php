<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait Test_admin_can_create_manual_recovery_snapshotOperation
{
    public function test_admin_can_create_manual_recovery_snapshot(): void
    {
        $this->actingAsAdmin();
        $this->mockBackupService();
        $response = $this->post('/settings/snapshots', ['label' => 'Before risky maintenance']);
        $response->assertRedirect('/settings?tab=system');
        $this->assertDatabaseHas('system_snapshots', ['tenant_id' => $this->tenant->id, 'label' => 'Before risky maintenance', 'version' => '1.0.1', 'status' => 'ready', 'backup_filename' => 'backup-test.sql.gz']);
        $snapshot = \App\Models\SystemSnapshot::withoutGlobalScopes()->latest()->firstOrFail();
        $this->assertFileExists($snapshot->snapshot_archive_path);
        $this->assertFileExists($snapshot->snapshot_manifest_path);
    }
}
