<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait Discard
{
    public function discard(\App\Models\SystemUpdate $update, \App\Services\UpdateManagerService $updates)
    {
        try {
            $version = $update->version_to;
            $updates->discardPreparedUpdate($update);
            return redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM])->with('success', "Discarded prepared update {$version}.");
        } catch (\Throwable $exception) {
            return redirect()->route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM])->with('error', $exception->getMessage());
        }
    }
}
