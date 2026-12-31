<?php

namespace App\Http\Controllers\Concerns\BuyerController;

trait Store
{
    /**
     * Store a newly created buyer.
     */
    public function store(\App\Http\Requests\BuyerRequest $request)
    {
        $this->authorize('create', \App\Models\Buyer::class);
        $data = $request->validated();
        $data['tenant_id'] = auth()->user()->tenant_id;
        $buyer = \App\Models\Buyer::create($data);
        \App\Models\AuditLog::log('buyer.created', $buyer);
        $label = \App\Services\BusinessModeService::isRealEstate() ? __('Client created successfully.') : __('Buyer created successfully.');
        return redirect()->route('buyers.show', $buyer)->with('success', $label);
    }
}
