<?php

namespace App\Services\Concerns\UpdateManagerService;

trait BuildWarnings
{
    private function buildWarnings(string $targetVersion): array
    {
        $warnings = ["This updater preserves .env, server/storage/, server/public/storage, and server/plugins/ during patching.", 'A fresh database backup will be created automatically before any files are replaced.', 'A recovery snapshot is created immediately before patching so you can restore the last known-good state if the upgrade fails badly.', 'Use recovery snapshots only when necessary. Restoring a snapshot overwrites newer code and database changes created after the snapshot time.'];
        $pluginDirectories = array_values(array_filter(\Illuminate\Support\Facades\File::directories($this->installRoot() . DIRECTORY_SEPARATOR . 'server/plugins'), fn(string $directory) => basename($directory) !== '.gitkeep'));
        if ($pluginDirectories !== []) {
            $warnings[] = 'Installed plugins are preserved. Review plugin compatibility before applying the update.';
        }
        $warnings[] = "Prepared package target version: {$targetVersion}.";
        return $warnings;
    }
}
