<?php

namespace App\Services\Concerns\UpdateManagerService;

trait MarkStaleManualSnapshotAsFailed
{
    private function markStaleManualSnapshotAsFailed(\App\Models\SystemSnapshot $snapshot, bool $requireAgeCheck = true): void
    {
        $snapshot = \App\Models\SystemSnapshot::withoutGlobalScopes()->findOrFail($snapshot->getKey());
        if ($snapshot->status !== \App\Support\Constants::ENUM_CREATING) {
            return;
        }
        if ($requireAgeCheck && optional($snapshot->updated_at)?->gt(now()->subSeconds(180))) {
            return;
        }
        foreach ([$snapshot->snapshot_archive_path, $snapshot->snapshot_manifest_path, rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.zip", rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.json"] as $path) {
            if (filled($path) && \Illuminate\Support\Facades\File::exists($path)) {
                \Illuminate\Support\Facades\File::delete($path);
            }
        }
        foreach (glob(rtrim((string) config('update-manager.snapshot_root'), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "snapshot-{$snapshot->id}.zip.*") ?: [] as $tempPath) {
            if (is_file($tempPath)) {
                @unlink($tempPath);
            }
        }
        $snapshot->forceFill([\App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_FAILED, 'summary' => 'Manual recovery snapshot failed before completion.', 'error_message' => 'Snapshot creation did not complete. The request stopped before the recovery archive was finalized.', 'snapshot_archive_path' => null, 'snapshot_manifest_path' => null])->save();
    }
}
