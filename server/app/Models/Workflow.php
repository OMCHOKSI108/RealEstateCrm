<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;

class Workflow extends Model
{
    use HasFactory;

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOW_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOW_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    /**
     * Get all steps for this workflow, ordered by position.
     */
    public function steps()
    {
        return $this->hasMany(WorkflowStep::class)->orderBy('position');
    }

    /**
     * Get all run logs for this workflow.
     */
    public function runLogs()
    {
        return $this->hasMany(WorkflowRunLog::class);
    }

    /**
     * Scope: only active workflows.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the first step (position = 1).
     */
    public function firstStep()
    {
        return $this->steps()->orderBy('position')->first();
    }

    /**
     * Available trigger types with labels.
     */
    public static function triggerTypes(): array
    {
        return [
            'lead.created' => __('Lead Created'),
            'lead.status_changed' => __('Lead Status Changed'),
            'deal.stage_changed' => __('Deal Stage Changed'),
            'activity.logged' => __('Activity Logged'),
            'task.overdue' => __('Task Overdue'),
            'lead.score_above' => __('Lead Score Above Threshold'),
            'manual' => __('Manual Trigger'),
        ];
    }

    /**
     * Get translated trigger label.
     */
    public function getTriggerLabelAttribute(): string
    {
        $types = self::triggerTypes();
        return $types[$this->trigger_type] ?? ucwords(str_replace(['.', '_'], ' ', $this->trigger_type));
    }
}
