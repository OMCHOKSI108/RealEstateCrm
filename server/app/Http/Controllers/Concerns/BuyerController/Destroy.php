<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Destroy
{
    /**
     * Remove the specified buyer.
     */
    public function destroy(\App\Models\Buyer $buyer)
    {
        $this->authorize(\App\Support\Constants::ENUM_DELETE, $buyer);
        \App\Models\AuditLog::log('buyer.deleted', $buyer);
        $buyer->delete();
        $label = \App\Services\BusinessModeService::isRealEstate() ? __('Client deleted successfully.') : __('Buyer deleted successfully.');
        return redirect()->route('buyers.index')->with('success', $label);
    }
}
