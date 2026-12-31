<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait StreamSnapshotProgress
{
    private function streamSnapshotProgress(\App\Models\SystemSnapshot $snapshot, \App\Services\UpdateManagerService $updates): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->stream(function () use ($snapshot, $updates) {
            $send = function (array $payload): void {
                echo json_encode($payload, JSON_UNESCAPED_SLASHES) . "\n";
                @ob_flush();
                flush();
            };
            $send(array_merge(['success' => true, 'message' => 'Manual recovery snapshot started.'], $this->snapshotPayload($snapshot)));
            try {
                $finalSnapshot = $updates->processManualSnapshot($snapshot, function (\App\Models\SystemSnapshot $progressSnapshot) use ($send): void {
                    $send(array_merge(['success' => true], $this->snapshotPayload($progressSnapshot)));
                });
                \App\Models\AuditLog::log('system.snapshot_created', $finalSnapshot, null, ['version' => $finalSnapshot->version, 'backup_filename' => $finalSnapshot->backup_filename]);
                $send(array_merge(['success' => true, 'message' => 'Manual recovery snapshot created successfully.'], $this->snapshotPayload($finalSnapshot)));
            } catch (\Throwable $exception) {
                $send(array_merge(['success' => false, 'message' => $exception->getMessage()], $this->snapshotPayload($snapshot)));
            }
        }, 200, ['Content-Type' => 'application/x-ndjson', 'Cache-Control' => 'no-cache, no-store, must-revalidate', 'X-Accel-Buffering' => 'no']);
    }
}
