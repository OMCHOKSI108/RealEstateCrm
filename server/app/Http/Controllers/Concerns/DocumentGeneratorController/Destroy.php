<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait Destroy
{
    /**
     * Delete a generated document.
     */
    public function destroy(\App\Models\GeneratedDocument $document)
    {
        $dealId = $document->deal_id;
        $name = $document->name;
        $document->delete();
        \App\Models\AuditLog::log('document.deleted', null, ['name' => $name]);
        return redirect()->route('documents.generate', $dealId)->with('success', __('Document deleted successfully.'));
    }
}
