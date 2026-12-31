<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait Show
{
    public function show(\App\Models\OpenHouse $openHouse)
    {
        $this->authorize('view', $openHouse);
        $openHouse->load([\App\Support\Constants::ENUM_PROPERTY, \App\Support\Constants::ENUM_AGENT, 'attendees.lead']);
        return view('open-houses.show', compact('openHouse'));
    }
}
