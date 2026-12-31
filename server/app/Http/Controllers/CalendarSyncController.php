<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CalendarSyncController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\CalendarSyncController\Settings;
    use \App\Http\Controllers\Concerns\CalendarSyncController\GenerateFeed;
    use \App\Http\Controllers\Concerns\CalendarSyncController\IcalFeed;
    use \App\Http\Controllers\Concerns\CalendarSyncController\ImportFromUrl;
    use \App\Http\Controllers\Concerns\CalendarSyncController\Disconnect;
    use \App\Http\Controllers\Concerns\CalendarSyncController\IsUrlSafe;
    use \App\Http\Controllers\Concerns\CalendarSyncController\BuildIcal;
    use \App\Http\Controllers\Concerns\CalendarSyncController\ParseIcal;
    use \App\Http\Controllers\Concerns\CalendarSyncController\EscapeIcalText;
}
