<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait PrintDocument
{
    /**
     * Print-optimized view for browser print-to-PDF.
     */
    public function print(\App\Models\GeneratedDocument $document)
    {
        $document->loadMissing(['deal.tenant']);
        $companyName = $document->deal?->tenant?->name ?? auth()->user()->tenant->name ?? '';
        return view('documents.print', ['content' => $document->content, 'documentName' => $document->name, 'companyName' => $companyName]);
    }
}
