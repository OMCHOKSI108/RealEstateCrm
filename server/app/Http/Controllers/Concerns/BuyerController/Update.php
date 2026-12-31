<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Update
{
    /**
     * Update the specified buyer.
     */
    public function update(\App\Http\Requests\BuyerRequest $request, \App\Models\Buyer $buyer)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $buyer);
        $data = $request->validated();
        $buyer->update($data);
        \App\Models\AuditLog::log('buyer.updated', $buyer);
        $label = \App\Services\BusinessModeService::isRealEstate() ? __('Client updated successfully.') : __('Buyer updated successfully.');
        return redirect()->route('buyers.show', $buyer)->with('success', $label);
    }
}
