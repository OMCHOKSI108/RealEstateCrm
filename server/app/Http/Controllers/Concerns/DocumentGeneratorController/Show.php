<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait Show
{
    /**
     * Display the generated document.
     */
    public function show(\App\Models\GeneratedDocument $document)
    {
        $document->loadMissing([\App\Support\Constants::ENUM_DEAL, 'template', \App\Support\Constants::ENUM_USER]);
        return view('documents.show', compact('document'));
    }
}
