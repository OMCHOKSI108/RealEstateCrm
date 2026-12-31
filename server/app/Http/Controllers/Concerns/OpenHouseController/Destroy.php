<?php

namespace App\Http\Controllers\Concerns\OpenHouseController;

trait Destroy
{
    public function destroy(\App\Models\OpenHouse $openHouse)
    {
        $this->authorize(\App\Support\Constants::ENUM_DELETE, $openHouse);
        $openHouse->delete();
        return redirect()->route('open-houses.index')->with('success', __('Open house deleted successfully.'));
    }
}
