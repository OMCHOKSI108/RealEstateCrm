<?php

namespace Tests\Feature;

use App\Models\SystemUpdate;
use App\Services\Settings\BackupService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;
use ZipArchive;
class UpdateManagerTest extends \Tests\TestCase
{
    use \Tests\Feature\Concerns\UpdateManagerTest\SetUpOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\TearDownOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\Test_admin_can_stage_newer_release_zipOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\Test_apply_update_creates_backup_and_preserves_protected_pathsOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\Test_admin_can_create_manual_recovery_snapshotOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\Test_manual_snapshot_preserves_empty_plugins_directoryOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\MockBackupServiceOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\MakeReleaseZipOperation;
    use \Tests\Feature\Concerns\UpdateManagerTest\UploadedZipOperation;
    private string $tempRoot;
}
