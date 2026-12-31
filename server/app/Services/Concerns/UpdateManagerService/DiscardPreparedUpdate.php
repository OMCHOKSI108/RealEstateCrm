<?php

namespace App\Services\Concerns\UpdateManagerService;

trait DiscardPreparedUpdate
{
    public function discardPreparedUpdate(\App\Models\SystemUpdate $update): void
    {
        $this->ensureSchemaReady();
        if ($update->status !== \App\Support\Constants::ENUM_PREPARED) {
            throw new \RuntimeException('Only prepared updates can be discarded.');
        }
        if (\Illuminate\Support\Facades\File::isDirectory($update->stage_path)) {
            \Illuminate\Support\Facades\File::deleteDirectory(dirname($update->stage_path));
        }
        $update->delete();
    }
}
