<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Deal;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowRunLog;
use App\Models\WorkflowStep;
use App\Services\CustomFieldService;
use App\Services\WorkflowEngine;
use Illuminate\Http\Request;
class WorkflowController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\WorkflowController\Index;
    use \App\Http\Controllers\Concerns\WorkflowController\Create;
    use \App\Http\Controllers\Concerns\WorkflowController\Store;
    use \App\Http\Controllers\Concerns\WorkflowController\Edit;
    use \App\Http\Controllers\Concerns\WorkflowController\Update;
    use \App\Http\Controllers\Concerns\WorkflowController\Destroy;
    use \App\Http\Controllers\Concerns\WorkflowController\Toggle;
    use \App\Http\Controllers\Concerns\WorkflowController\StoreStep;
    use \App\Http\Controllers\Concerns\WorkflowController\UpdateStep;
    use \App\Http\Controllers\Concerns\WorkflowController\DestroyStep;
    use \App\Http\Controllers\Concerns\WorkflowController\ReorderSteps;
    use \App\Http\Controllers\Concerns\WorkflowController\Logs;
    use \App\Http\Controllers\Concerns\WorkflowController\TriggerManual;
    use \App\Http\Controllers\Concerns\WorkflowController\Templates;
    use \App\Http\Controllers\Concerns\WorkflowController\CreateFromTemplate;
}
