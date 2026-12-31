<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait Store
{
    /**
     * Generate a document from template + deal data.
     */
    public function store(\Illuminate\Http\Request $request, \App\Models\Deal $deal)
    {
        $request->validate(['template_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_EXISTS_DOCUMENT_TEMPLATES_ID_b01f4894'], 'name' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf']]);
        $template = \App\Models\DocumentTemplate::findOrFail($request->template_id);
        $deal->loadMissing(['lead.property', 'tenant', 'buyerMatches.buyer']);
        $rendered = $this->mergeService->merge($template->content, $deal);
        // Strip script tags to prevent stored XSS in rendered documents
        $rendered = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $rendered);
        $rendered = preg_replace('/\bon\w+\s*=\s*["\'][^"\']*["\']/i', '', $rendered);
        $documentName = $request->input('name') ?: $template->name . ' - ' . ($deal->lead->full_name ?? $deal->title);
        $document = \App\Models\GeneratedDocument::create(['tenant_id' => auth()->user()->tenant_id, 'deal_id' => $deal->id, 'template_id' => $template->id, 'user_id' => auth()->id(), 'name' => $documentName, 'content' => $rendered]);
        \App\Models\AuditLog::log('document.generated', $document, null, ['template' => $template->name, \App\Support\Constants::ENUM_DEAL => $deal->title]);
        return redirect()->route('documents.show', $document)->with('success', __('Document generated successfully.'));
    }
}
