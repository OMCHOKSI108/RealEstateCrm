<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait AddAttendee
{
    public function addAttendee(\Illuminate\Http\Request $request, \App\Models\OpenHouse $openHouse)
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $openHouse);
        $data = $request->validate(['first_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e'], 'last_name' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_MAX_100_83e3706e'], \App\Support\Constants::ENUM_EMAIL => \App\Support\Constants::VALIDATION_RULES['NULLABLE_EMAIL_MAX_255_883521c1'], 'phone' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_50_64d39b69'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], \App\Support\Constants::ENUM_INTERESTED => \App\Support\Constants::VALIDATION_RULES['NULLABLE_BOOLEAN_b2af22e6']]);
        $tenantId = auth()->user()->tenant_id;
        $data['tenant_id'] = $tenantId;
        $data['open_house_id'] = $openHouse->id;
        $data[\App\Support\Constants::ENUM_INTERESTED] = $request->boolean(\App\Support\Constants::ENUM_INTERESTED);
        // Try to match existing lead by email or phone
        $lead = null;
        if (!empty($data[\App\Support\Constants::ENUM_EMAIL])) {
            $lead = \App\Models\Lead::where('tenant_id', $tenantId)->where(\App\Support\Constants::ENUM_EMAIL, $data[\App\Support\Constants::ENUM_EMAIL])->first();
        }
        if (!$lead && !empty($data['phone'])) {
            $lead = \App\Models\Lead::where('tenant_id', $tenantId)->where('phone', $data['phone'])->first();
        }
        // Auto-create lead if no match found
        if (!$lead) {
            $lead = \App\Models\Lead::create(['tenant_id' => $tenantId, 'agent_id' => $openHouse->agent_id, 'first_name' => $data['first_name'], 'last_name' => $data['last_name'], \App\Support\Constants::ENUM_EMAIL => $data[\App\Support\Constants::ENUM_EMAIL] ?? null, 'phone' => $data['phone'] ?? null, 'lead_source' => \App\Support\Constants::ENUM_OPEN_HOUSE, \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_INQUIRY, 'temperature' => \App\Support\Constants::ENUM_WARM]);
        }
        $data['lead_id'] = $lead->id;
        $attendee = \App\Models\OpenHouseAttendee::create($data);
        $openHouse->increment('attendee_count');
        $attendee->load(\App\Support\Constants::ENUM_LEAD);
        return response()->json(['success' => true, 'attendee' => ['id' => $attendee->id, 'first_name' => $attendee->first_name, 'last_name' => $attendee->last_name, \App\Support\Constants::ENUM_EMAIL => $attendee->email, 'phone' => $attendee->phone, \App\Support\Constants::ENUM_INTERESTED => $attendee->interested, 'lead_id' => $attendee->lead_id, 'lead_name' => $attendee->lead ? $attendee->lead->first_name . ' ' . $attendee->lead->last_name : null]]);
    }
}
