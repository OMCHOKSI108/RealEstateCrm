<?php

namespace App\Services;

use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use App\Models\Workflow;
use App\Models\WorkflowRunLog;
use App\Models\WorkflowStep;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class WorkflowEngine extends \App\Core\BaseService
{
    use \App\Services\Concerns\WorkflowEngine\Trigger;
    use \App\Services\Concerns\WorkflowEngine\MatchesTriggerConfig;
    use \App\Services\Concerns\WorkflowEngine\ExecuteWorkflow;
    use \App\Services\Concerns\WorkflowEngine\ExecuteFromStep;
    use \App\Services\Concerns\WorkflowEngine\GetNextPositionStep;
    use \App\Services\Concerns\WorkflowEngine\EvaluateCondition;
    use \App\Services\Concerns\WorkflowEngine\ExecuteAction;
    use \App\Services\Concerns\WorkflowEngine\ActionSendEmail;
    use \App\Services\Concerns\WorkflowEngine\ActionSendSms;
    use \App\Services\Concerns\WorkflowEngine\ActionCreateTask;
    use \App\Services\Concerns\WorkflowEngine\ActionUpdateField;
    use \App\Services\Concerns\WorkflowEngine\ActionAssignAgent;
    use \App\Services\Concerns\WorkflowEngine\ActionAddTag;
    use \App\Services\Concerns\WorkflowEngine\ActionNotifyUser;
    use \App\Services\Concerns\WorkflowEngine\ActionWebhook;
    use \App\Services\Concerns\WorkflowEngine\ActionAiQualifyLead;
    use \App\Services\Concerns\WorkflowEngine\ProcessDelayedSteps;
    use \App\Services\Concerns\WorkflowEngine\ReplaceMergeFields;
    use \App\Services\Concerns\WorkflowEngine\ResolveFieldValue;
}
