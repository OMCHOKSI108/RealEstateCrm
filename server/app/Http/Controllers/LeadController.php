<?php

namespace App\Http\Controllers;

use App\Events\LeadStatusChanged;
use App\Facades\Hooks;
use App\Http\Requests\LeadRequest;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadClaim;
use App\Models\LeadPhoto;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\CustomFieldService;
use App\Services\AssignmentHistoryService;
use App\Services\MotivationScoreService;
use Illuminate\Support\Facades\DB;
use App\Notifications\LeadAssigned;
use Illuminate\Support\Facades\Storage;
class LeadController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\LeadController\Index;
    use \App\Http\Controllers\Concerns\LeadController\BulkAction;
    use \App\Http\Controllers\Concerns\LeadController\Create;
    use \App\Http\Controllers\Concerns\LeadController\Store;
    use \App\Http\Controllers\Concerns\LeadController\Show;
    use \App\Http\Controllers\Concerns\LeadController\Edit;
    use \App\Http\Controllers\Concerns\LeadController\Update;
    use \App\Http\Controllers\Concerns\LeadController\Destroy;
    use \App\Http\Controllers\Concerns\LeadController\UpdateStatus;
    use \App\Http\Controllers\Concerns\LeadController\Claim;
    use \App\Http\Controllers\Concerns\LeadController\UploadPhoto;
    use \App\Http\Controllers\Concerns\LeadController\DeletePhoto;
    use \App\Http\Controllers\Concerns\LeadController\Export;
    use \App\Http\Controllers\Concerns\LeadController\GetAgents;
}
