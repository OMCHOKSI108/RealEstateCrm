<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait StreamRestoreProgress
{
    private function streamRestoreProgress(\App\Models\SystemSnapshot $snapshot, \App\Services\UpdateManagerService $updates): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->stream(function () use ($snapshot, $updates) {
            $redirectUrl = route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM]);
            $send = function (array $payload): void {
                echo json_encode($payload, JSON_UNESCAPED_SLASHES) . "\n";
                @ob_flush();
                flush();
            };
            $send(['success' => true, 'step' => 'start', 'message' => __('Starting snapshot restore.'), 'redirect_url' => $redirectUrl, 'is_terminal' => false]);
            try {
                $restored = $updates->restoreManualSnapshot($snapshot, function (string $step) use ($send, $redirectUrl): void {
                    $send(['success' => true, 'step' => $step, 'message' => $this->restoreStepMessage($step), 'redirect_url' => $redirectUrl, 'is_terminal' => $step === 'done']);
                });
                \App\Models\AuditLog::log('system.snapshot_restored', $restored, null, ['version' => $restored->version, 'backup_filename' => $restored->backup_filename]);
                $send(['success' => true, 'step' => 'done', 'message' => __('Manual recovery snapshot restored successfully.'), 'redirect_url' => $redirectUrl, 'is_terminal' => true]);
            } catch (\Throwable $exception) {
                $send(['success' => false, 'step' => \App\Support\Constants::ENUM_FAILED, 'message' => $exception->getMessage(), 'redirect_url' => $redirectUrl, 'is_terminal' => true]);
            }
        }, 200, ['Content-Type' => 'application/x-ndjson', 'Cache-Control' => 'no-cache, no-store, must-revalidate', 'X-Accel-Buffering' => 'no']);
    }
}
