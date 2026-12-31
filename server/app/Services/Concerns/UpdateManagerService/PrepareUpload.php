<?php

namespace App\Services\Concerns\UpdateManagerService;

trait PrepareUpload
{
    public function prepareUpload(\Illuminate\Http\UploadedFile $file, int $tenantId, ?int $userId = null): \App\Models\SystemUpdate
    {
        $this->ensureSchemaReady();
        $this->ensureDirectories();
        $currentVersion = (string) config('app.version', '1.0.0');
        $packageHash = hash_file('sha256', $file->getRealPath());
        $stageRoot = $this->makeStageRoot();
        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) {
            throw new \RuntimeException('Unable to open the uploaded release ZIP.');
        }
        if (!$this->extractZipSafely($zip, $stageRoot)) {
            $zip->close();
            \Illuminate\Support\Facades\File::deleteDirectory($stageRoot);
            throw new \RuntimeException('The uploaded ZIP has an invalid or unsafe directory structure.');
        }
        $zip->close();
        $packageRoot = $this->resolvePackageRoot($stageRoot);
        $targetVersion = $this->readPackageVersion($packageRoot);
        if (!version_compare($targetVersion, $currentVersion, '>')) {
            \Illuminate\Support\Facades\File::deleteDirectory($stageRoot);
            throw new \RuntimeException("This package targets version {$targetVersion}. Upload a newer release than the installed version {$currentVersion}.");
        }
        $this->validatePackageShape($packageRoot);
        $warnings = $this->buildWarnings($targetVersion);
        \App\Models\SystemUpdate::withoutGlobalScopes()->where('tenant_id', $tenantId)->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_PREPARED)->update([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_SUPERSEDED]);
        $update = \App\Models\SystemUpdate::create(['tenant_id' => $tenantId, 'user_id' => $userId, 'version_from' => $currentVersion, 'version_to' => $targetVersion, 'package_name' => $file->getClientOriginalName(), 'package_sha256' => $packageHash, 'stage_path' => $packageRoot, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_PREPARED, 'warnings' => $warnings, 'summary' => 'Prepared for in-app patching. A database backup and a pre-update recovery snapshot will be created automatically before file replacement.']);
        $this->appendLog($update, "Prepared {$targetVersion} from {$file->getClientOriginalName()}.");
        return $update;
    }
}
