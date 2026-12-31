<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait PreviewWithDeal
{
    /**
     * AJAX: Preview a template merged with real deal data.
     */
    public function previewWithDeal(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $request->validate(['template_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EXISTS_DOCUMENT_TEMPLATES_ID_b01f4894']]);
        $template = \App\Models\DocumentTemplate::findOrFail($request->template_id);
        $deal->loadMissing(['lead.property', 'tenant', 'buyerMatches.buyer']);
        $rendered = $this->mergeService->merge($template->content, $deal);
        return response()->json(['html' => $rendered]);
    }
}
