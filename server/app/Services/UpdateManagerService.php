<?php

namespace App\Services;

use App\Models\SystemSnapshot;
use App\Models\SystemUpdate;
use App\Services\Settings\BackupService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;
class UpdateManagerService extends \App\Core\BaseService
{
    use \App\Services\Concerns\UpdateManagerService\BeginLongRunningOperation;
    use \App\Services\Concerns\UpdateManagerService\PrepareUpload;
    use \App\Services\Concerns\UpdateManagerService\ApplyPreparedUpdate;
    use \App\Services\Concerns\UpdateManagerService\RestoreSnapshot;
    use \App\Services\Concerns\UpdateManagerService\DiscardPreparedUpdate;
    use \App\Services\Concerns\UpdateManagerService\CreateManualSnapshot;
    use \App\Services\Concerns\UpdateManagerService\ProcessManualSnapshot;
    use \App\Services\Concerns\UpdateManagerService\DispatchManualSnapshotProcess;
    use \App\Services\Concerns\UpdateManagerService\UpdateManualSnapshotProgress;
    use \App\Services\Concerns\UpdateManagerService\RestoreManualSnapshot;
    use \App\Services\Concerns\UpdateManagerService\HistoryForTenant;
    use \App\Services\Concerns\UpdateManagerService\PreparedUpdateForTenant;
    use \App\Services\Concerns\UpdateManagerService\ManualSnapshotsForTenant;
    use \App\Services\Concerns\UpdateManagerService\RefreshManualSnapshotState;
    use \App\Services\Concerns\UpdateManagerService\MarkStaleManualSnapshotsAsFailed;
    use \App\Services\Concerns\UpdateManagerService\MarkStaleManualSnapshotAsFailed;
    use \App\Services\Concerns\UpdateManagerService\DeleteManualSnapshot;
    use \App\Services\Concerns\UpdateManagerService\EnsureDirectories;
    use \App\Services\Concerns\UpdateManagerService\SchemaReady;
    use \App\Services\Concerns\UpdateManagerService\EnsureSchemaReady;
    use \App\Services\Concerns\UpdateManagerService\InstallRoot;
    use \App\Services\Concerns\UpdateManagerService\MakeStageRoot;
    use \App\Services\Concerns\UpdateManagerService\MakeRestoreStageRoot;
    use \App\Services\Concerns\UpdateManagerService\ResolvePackageRoot;
    use \App\Services\Concerns\UpdateManagerService\ReadPackageVersion;
    use \App\Services\Concerns\UpdateManagerService\ValidatePackageShape;
    use \App\Services\Concerns\UpdateManagerService\BuildWarnings;
    use \App\Services\Concerns\UpdateManagerService\CreateBackup;
    use \App\Services\Concerns\UpdateManagerService\SnapshotEnv;
    use \App\Services\Concerns\UpdateManagerService\CreateRecoverySnapshot;
    use \App\Services\Concerns\UpdateManagerService\CreateStandaloneSnapshot;
    use \App\Services\Concerns\UpdateManagerService\SnapshotPaths;
    use \App\Services\Concerns\UpdateManagerService\AddDirectoryToZip;
    use \App\Services\Concerns\UpdateManagerService\RestoreDatabaseBackup;
    use \App\Services\Concerns\UpdateManagerService\RestoreSnapshotIntoInstall;
    use \App\Services\Concerns\UpdateManagerService\RestoreStandaloneSnapshotIntoInstall;
    use \App\Services\Concerns\UpdateManagerService\RestorePathsIntoInstallSafely;
    use \App\Services\Concerns\UpdateManagerService\ReplaceInstallPathsFromSource;
    use \App\Services\Concerns\UpdateManagerService\CaptureCurrentInstallState;
    use \App\Services\Concerns\UpdateManagerService\RestoreInstallStateFromRollback;
    use \App\Services\Concerns\UpdateManagerService\SyncDirectoryFromSource;
    use \App\Services\Concerns\UpdateManagerService\CopyDirectoryTreeSkippingProtected;
    use \App\Services\Concerns\UpdateManagerService\DeleteDirectoryContentsSkippingProtected;
    use \App\Services\Concerns\UpdateManagerService\DirectoryIsEmpty;
    use \App\Services\Concerns\UpdateManagerService\DeleteFilesystemEntry;
    use \App\Services\Concerns\UpdateManagerService\FlushOpcache;
    use \App\Services\Concerns\UpdateManagerService\AssertRestoreTargetsWritable;
    use \App\Services\Concerns\UpdateManagerService\MakeRollbackStageRoot;
    use \App\Services\Concerns\UpdateManagerService\AssertSnapshotPathsExist;
    use \App\Services\Concerns\UpdateManagerService\AssertCriticalPathsRestored;
    use \App\Services\Concerns\UpdateManagerService\ReadSnapshotPaths;
    use \App\Services\Concerns\UpdateManagerService\ReadStandaloneSnapshotPaths;
    use \App\Services\Concerns\UpdateManagerService\HasSnapshot;
    use \App\Services\Concerns\UpdateManagerService\HasManualSnapshot;
    use \App\Services\Concerns\UpdateManagerService\SnapshotStandaloneEnv;
    use \App\Services\Concerns\UpdateManagerService\RunPostRestoreMaintenance;
    use \App\Services\Concerns\UpdateManagerService\CopyReleaseIntoInstall;
    use \App\Services\Concerns\UpdateManagerService\CopyDirectoryContents;
    use \App\Services\Concerns\UpdateManagerService\IsProtectedPath;
    use \App\Services\Concerns\UpdateManagerService\AppendLog;
    use \App\Services\Concerns\UpdateManagerService\ExtractZipSafely;
    public function __construct(private readonly \App\Services\Settings\BackupService $backupService)
    {
    }
}
