<?php

namespace App\Http\Controllers\Concerns\ListController;

trait Import
{
    /**
     * Handle CSV import - dispatches to queue if available, otherwise processes synchronously.
     */
    public function import(\Illuminate\Http\Request $request)
    {
        $request->validate(['file' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_CSV_TXT_MAX_5120_65ee7e48'], 'name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_255_ba32e1bf'], 'column_mapping' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_ARRAY_e31aef79'], 'dedupe_strategy' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_IN_SKIP_UPDATE_CREATE_NEW_9e2157f8']]);
        $file = $request->file('file');
        $tenantId = auth()->user()->tenant_id;
        // Create the list record
        $leadList = \App\Models\LeadList::create(['tenant_id' => $tenantId, 'name' => $request->name, \App\Support\Constants::ENUM_TYPE => $request->type, 'record_count' => 0, 'imported_at' => now()]);
        // Create ImportLog entry with 'pending' status
        $importLog = \App\Models\ImportLog::create(['tenant_id' => $tenantId, 'list_id' => $leadList->id, 'user_id' => auth()->id(), 'filename' => $file->getClientOriginalName(), \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_PENDING, 'total_rows' => 0, 'imported_rows' => 0, 'skipped_rows' => 0, 'duplicate_rows' => 0, 'dedupe_strategy' => $request->input('dedupe_strategy', \App\Support\Constants::ENUM_SKIP)]);
        // Store file temporarily
        $storedPath = $file->store('imports', \App\Support\Constants::ENUM_LOCAL);
        $fullPath = storage_path('app/' . $storedPath);
        $columnMapping = $request->column_mapping;
        $dedupeStrategy = $request->input('dedupe_strategy', \App\Support\Constants::ENUM_SKIP);
        // Try to dispatch to queue; fall back to sync if queue driver is 'sync'
        if (config('queue.default') !== 'sync') {
            \App\Jobs\ProcessCsvImport::dispatch($importLog->id, $fullPath, $tenantId, $leadList->id, $columnMapping, $dedupeStrategy);
            return redirect()->route('lists.index')->with('success', "Import queued. You can track progress on this page.");
        }
        // Synchronous fallback
        $this->processImportSync($fullPath, $tenantId, $leadList, $importLog, $columnMapping, $dedupeStrategy);
        $importLog->refresh();
        return redirect()->route('lists.index')->with('success', "Import complete: {$importLog->imported_rows} imported, {$importLog->skipped_rows} skipped, {$importLog->duplicate_rows} duplicates.");
    }
}
