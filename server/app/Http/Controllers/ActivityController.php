<?php

namespace App\Http\Controllers;

use App\Events\ActivityLogged;
use App\Facades\Hooks;
use App\Http\Requests\ActivityRequest;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Deal;
use App\Models\Lead;
use App\Services\CustomFieldService;
use App\Services\DncService;
use App\Services\MotivationScoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class ActivityController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\ActivityController\Store;
    use \App\Http\Controllers\Concerns\ActivityController\SendEmail;
    use \App\Http\Controllers\Concerns\ActivityController\ReplaceMergeTags;
    use \App\Http\Controllers\Concerns\ActivityController\Update;
    use \App\Http\Controllers\Concerns\ActivityController\Destroy;
    use \App\Http\Controllers\Concerns\ActivityController\StoreDealActivity;
    use \App\Http\Controllers\Concerns\ActivityController\AuthorizeDeal;
    use \App\Http\Controllers\Concerns\ActivityController\AuthorizeLead;
    use \App\Http\Controllers\Concerns\ActivityController\AuthorizeActivity;
}
