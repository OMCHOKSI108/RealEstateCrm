<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait RemoveAttendee
{
    public function removeAttendee(\App\Models\OpenHouseAttendee $attendee)
    {
        $openHouse = $attendee->openHouse;
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $openHouse);
        $attendee->delete();
        $openHouse->decrement('attendee_count');
        return response()->json(['success' => true]);
    }
}
