<?php

namespace App\Http\Controllers\Concerns\ListController;

trait ImportStatus
{
    /**
     * Get import status for AJAX polling.
     */
    public function importStatus(\App\Models\ImportLog $importLog)
    {
        return response()->json([\App\Support\Constants::ENUM_STATUS => $importLog->status, 'total_rows' => $importLog->total_rows, 'imported_rows' => $importLog->imported_rows, 'skipped_rows' => $importLog->skipped_rows, 'duplicate_rows' => $importLog->duplicate_rows, 'error_message' => $importLog->error_message]);
    }
}
