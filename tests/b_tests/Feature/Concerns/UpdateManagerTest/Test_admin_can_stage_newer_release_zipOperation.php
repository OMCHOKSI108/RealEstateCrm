<?php

namespace Tests\Feature\Concerns\UpdateManagerTest;

trait Test_admin_can_stage_newer_release_zipOperation
{
    public function test_admin_can_stage_newer_release_zip(): void
    {
        $this->actingAsAdmin();
        $zipPath = $this->makeReleaseZip('1.0.2', ['app/NewFile.php' => '<?php echo "new";']);
        $response = $this->post('/settings/updates/upload', ['release_zip' => $this->uploadedZip($zipPath)]);
        $response->assertRedirect('/settings?tab=system');
        $this->assertDatabaseHas('system_updates', ['tenant_id' => $this->tenant->id, 'version_from' => '1.0.1', 'version_to' => '1.0.2', 'status' => 'prepared']);
    }
}
