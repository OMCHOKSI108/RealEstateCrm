<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\OpenHouse;
use App\Models\OpenHouseAttendee;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class OpenHouseController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\OpenHouseController\Index;
    use \App\Http\Controllers\Concerns\OpenHouseController\Create;
    use \App\Http\Controllers\Concerns\OpenHouseController\Store;
    use \App\Http\Controllers\Concerns\OpenHouseController\Show;
    use \App\Http\Controllers\Concerns\OpenHouseController\Edit;
    use \App\Http\Controllers\Concerns\OpenHouseController\Update;
    use \App\Http\Controllers\Concerns\OpenHouseController\Destroy;
    use \App\Http\Controllers\Concerns\OpenHouseController\AddAttendee;
    use \App\Http\Controllers\Concerns\OpenHouseController\RemoveAttendee;
}
