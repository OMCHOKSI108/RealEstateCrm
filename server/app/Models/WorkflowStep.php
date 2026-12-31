<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class WorkflowStep extends Model
{
    use HasFactory;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOWSTEP_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOWSTEP_CASTS'];
    }
    /**
     * The workflow this step belongs to.
     */
    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }
    /**
     * The next step (for conditions: the "yes" branch).
     */
    public function nextStep()
    {
        return $this->belongsTo(self::class, 'next_step_id');
    }
    /**
     * The alternate step (for conditions: the "no" branch).
     */
    public function altStep()
    {
        return $this->belongsTo(self::class, 'alt_step_id');
    }
    /**
     * Available step types.
     */
    public static function stepTypes(): array
    {
        return [\App\Support\Constants::ENUM_ACTION => __('Action'), \App\Support\Constants::ENUM_CONDITION => __('Condition'), \App\Support\Constants::ENUM_DELAY => __('Delay')];
    }
    /**
     * Available action types.
     */
    public static function actionTypes(): array
    {
        return ['send_email' => __('Send Email'), 'send_sms' => __('Send SMS'), \App\Support\Constants::ENUM_CREATE_TASK => __('Create Task'), 'update_field' => __('Update Field'), 'assign_agent' => __('Assign Agent'), 'add_tag' => __('Add Tag'), 'notify_user' => __('Notify User'), 'webhook' => __('Send Webhook'), 'ai_qualify_lead' => __('AI Qualify Lead')];
    }
    /**
     * Available condition operators.
     */
    public static function conditionOperators(): array
    {
        return ['equals' => __('Equals'), 'not_equals' => __('Not Equals'), 'contains' => __('Contains'), 'not_contains' => __('Does Not Contain'), 'greater_than' => __('Greater Than'), 'less_than' => __('Less Than'), 'is_empty' => __('Is Empty'), 'is_not_empty' => __('Is Not Empty')];
    }
    /**
     * Get a human-readable summary of this step.
     */
    public function getSummaryAttribute(): string
    {
        switch ($this->type) {
            case \App\Support\Constants::ENUM_DELAY:
                $minutes = $this->delay_minutes ?? 0;
                if ($minutes >= 1440) {
                    $days = floor($minutes / 1440);
                    return __(':count day(s)', ['count' => $days]);
                } elseif ($minutes >= 60) {
                    $hours = floor($minutes / 60);
                    return __(':count hour(s)', ['count' => $hours]);
                }
                return __(':count minute(s)', ['count' => $minutes]);
            case \App\Support\Constants::ENUM_CONDITION:
                $ops = self::conditionOperators();
                $op = $ops[$this->condition_operator] ?? $this->condition_operator;
                return "{$this->condition_field} {$op} {$this->condition_value}";
            case \App\Support\Constants::ENUM_ACTION:
                $types = self::actionTypes();
                $label = $types[$this->action_type] ?? $this->action_type;
                $config = $this->config ?? [];
                $detail = '';
                switch ($this->action_type) {
                    case 'send_email':
                        $detail = $config['subject'] ?? '';
                        break;
                    case 'send_sms':
                        $detail = \Illuminate\Support\Str::limit($config['message'] ?? '', 40);
                        break;
                    case \App\Support\Constants::ENUM_CREATE_TASK:
                        $detail = $config['title'] ?? '';
                        break;
                    case 'update_field':
                        $detail = ($config['field'] ?? '') . ' = ' . ($config['value'] ?? '');
                        break;
                    case 'add_tag':
                        $detail = $config['tag_name'] ?? '';
                        break;
                    case 'webhook':
                        $detail = $config['url'] ?? '';
                        break;
                }
                return $detail ? "{$label}: {$detail}" : $label;
            default:
                return $this->type;
        }
    }
}
