<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait BulkAction
{
    /**
     * Bulk action on selected buyers.
     */
    public function bulkAction(\Illuminate\Http\Request $request)
    {
        $this->authorize('bulkDelete', \App\Models\Buyer::class);
        $request->validate(['ids' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_ARRAY_MIN_1_19c1201c'], 'ids.*' => 'integer', \App\Support\Constants::ENUM_ACTION => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN_DELETE_0189ddf8']]);
        $buyers = \App\Models\Buyer::whereIn('id', $request->ids)->get();
        $count = $buyers->count();
        switch ($request->action) {
            case \App\Support\Constants::ENUM_DELETE:
                foreach ($buyers as $buyer) {
                    \App\Models\AuditLog::log('buyer.deleted', $buyer);
                    $buyer->delete();
                }
                $entityLabel = \App\Services\BusinessModeService::isRealEstate() ? 'client(s)' : 'buyer(s)';
                $message = "{$count} {$entityLabel} deleted.";
                break;
        }
        return redirect()->route('buyers.index')->with('success', $message);
    }
}
