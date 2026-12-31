<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait Edit
{
    public function edit(\App\Models\OpenHouse $openHouse)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $openHouse);
        $properties = \App\Models\Property::orderBy('address')->get(['id', 'address', 'city', 'state']);
        $agents = \App\Models\User::where('tenant_id', auth()->user()->tenant_id)->whereHas('role', fn($q) => $q->whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_AGENT, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT]))->orderBy('name')->get(['id', 'name']);
        return view('open-houses.edit', compact('openHouse', \App\Support\Constants::ENUM_PROPERTIES, 'agents'));
    }
}
