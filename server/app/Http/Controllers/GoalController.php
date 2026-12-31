<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Goal;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Http\Request;
class GoalController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\GoalController\Index;
    use \App\Http\Controllers\Concerns\GoalController\Create;
    use \App\Http\Controllers\Concerns\GoalController\Store;
    use \App\Http\Controllers\Concerns\GoalController\Edit;
    use \App\Http\Controllers\Concerns\GoalController\Update;
    use \App\Http\Controllers\Concerns\GoalController\Destroy;
    use \App\Http\Controllers\Concerns\GoalController\Forecast;
    use \App\Http\Controllers\Concerns\GoalController\StoreFromAi;
    use \App\Http\Controllers\Concerns\GoalController\CalculateDateRange;
}
