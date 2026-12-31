<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait RestoreStepMessage
{
    private function restoreStepMessage(string $step): string
    {
        return match ($step) {
            'validate' => __('Validating the snapshot archive and checking file permissions.'),
            'backup' => __('Creating a protective database backup before restoring.'),
            'maintenance' => __('Putting the CRM into maintenance mode.'),
            'database' => __('Restoring the database backup captured with this snapshot.'),
            'files' => __('Copying snapshot files back into the install directory.'),
            'post_restore' => __('Running post-restore maintenance (caches, migrations).'),
            'done' => __('Manual recovery snapshot restored successfully.'),
            'rollback' => __('Restore failed. Rolling back to the pre-restore database state.'),
            default => __('Processing restore step.'),
        };
    }
}
