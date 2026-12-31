<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait SnapshotPayload
{
    private function snapshotPayload(\App\Models\SystemSnapshot $snapshot): array
    {
        $snapshot->refresh();
        $details = match ($snapshot->status) {
            \App\Support\Constants::ENUM_CREATING => array_values(array_filter(['Snapshot record created.', $snapshot->backup_filename ? 'Database backup completed.' : 'Database backup is currently running.', $snapshot->env_snapshot_path ? 'Environment snapshot captured.' : null, $snapshot->snapshot_archive_path ? 'Recovery archive completed.' : 'Recovery archive is still being built.'])),
            'ready' => ['Database backup is available.', 'Recovery archive is available.', 'Snapshot creation finished successfully.'],
            \App\Support\Constants::ENUM_FAILED => array_values(array_filter(['Snapshot creation failed.', $snapshot->error_message])),
            \App\Support\Constants::ENUM_RESTORED => ['The snapshot was restored successfully.'],
            default => [],
        };
        return ['id' => $snapshot->id, \App\Support\Constants::ENUM_STATUS => $snapshot->status, 'summary' => $snapshot->summary, 'error_message' => $snapshot->error_message, 'backup_filename' => $snapshot->backup_filename, 'updated_at' => optional($snapshot->updated_at)?->toIso8601String(), 'status_url' => route('settings.snapshots.status', $snapshot), 'is_terminal' => in_array($snapshot->status, ['ready', \App\Support\Constants::ENUM_FAILED, \App\Support\Constants::ENUM_RESTORED], true), 'details' => $details, 'redirect_url' => route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM])];
    }
}
