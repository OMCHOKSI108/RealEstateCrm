<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait Create
{
    /**
     * Show form to select template and preview with real deal data.
     */
    public function create(\App\Models\Deal $deal)
    {
        $deal->loadMissing(['lead.property', 'tenant', 'buyerMatches.buyer']);
        $templates = \App\Models\DocumentTemplate::orderBy('name')->get();
        $generatedDocuments = \App\Models\GeneratedDocument::where('deal_id', $deal->id)->with(['template', \App\Support\Constants::ENUM_USER])->latest()->get();
        return view('documents.generate', compact(\App\Support\Constants::ENUM_DEAL, 'templates', 'generatedDocuments'));
    }
}
