<?php

namespace App\Http\Controllers\Concerns\DealController;

trait UploadDocument
{
    public function uploadDocument(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $this->authorize('uploadDocument', $deal);
        $request->validate(['document' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_PDF_JPG_JPEG_PNG_MAX_10240_8b4044c9']]);
        $file = $request->file('document');
        $path = $file->store("deals/{$deal->id}", \App\Support\Constants::ENUM_LOCAL);
        \App\Models\DealDocument::create(['tenant_id' => $deal->tenant_id, 'deal_id' => $deal->id, 'filename' => basename($path), 'original_name' => $file->getClientOriginalName(), 'mime_type' => $file->getMimeType(), 'size' => $file->getSize(), 'path' => $path]);
        return redirect()->back()->with('success', 'Document uploaded successfully.');
    }
}
