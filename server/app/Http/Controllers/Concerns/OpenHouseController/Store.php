<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait Store
{
    public function store(\Illuminate\Http\Request $request)
    {
        $this->authorize('create', \App\Models\OpenHouse::class);
        $data = $request->validate(['property_id' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], \Illuminate\Validation\Rule::exists(\App\Support\Constants::ENUM_PROPERTIES, 'id')->where('tenant_id', auth()->user()->tenant_id)], 'agent_id' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], \Illuminate\Validation\Rule::exists('users', 'id')->where('tenant_id', auth()->user()->tenant_id)], 'event_date' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_DATE_4fb7e51e'], 'start_time' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'end_time' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], \App\Support\Constants::ENUM_STATUS => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], \Illuminate\Validation\Rule::in(array_keys(\App\Models\OpenHouse::STATUSES))], 'description' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']]);
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['agent_id'] = $data['agent_id'] ?? auth()->id();
        $openHouse = \App\Models\OpenHouse::create($data);
        return redirect()->route('open-houses.show', $openHouse)->with('success', __('Open house scheduled successfully.'));
    }
}
