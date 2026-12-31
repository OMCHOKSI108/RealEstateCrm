<?php

namespace App\Http\Controllers\Concerns\DealController;

trait DownloadDocument
{
    public function downloadDocument(\App\Models\DealDocument $document)
    {
        $deal = \App\Models\Deal::findOrFail($document->deal_id);
        $this->authorize('view', $deal);
        return \Illuminate\Support\Facades\Storage::disk(\App\Support\Constants::ENUM_LOCAL)->download($document->path, $document->original_name);
    }
}
