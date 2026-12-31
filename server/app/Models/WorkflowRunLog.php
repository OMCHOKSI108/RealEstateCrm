<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class WorkflowRunLog extends Model
{
    use HasFactory;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOWRUNLOG_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_WORKFLOWRUNLOG_CASTS'];
    }
    /**
     * The workflow this log entry belongs to.
     */
    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }
    /**
     * The step this log entry is for.
     */
    public function step()
    {
        return $this->belongsTo(WorkflowStep::class, 'step_id');
    }
    /**
     * Get the related model (polymorphic manual lookup).
     */
    public function getModelAttribute()
    {
        if ($this->model_type && $this->model_id) {
            $class = $this->model_type;
            if (class_exists($class)) {
                return $class::withoutGlobalScopes()->find($this->model_id);
            }
        }
        return null;
    }
    /**
     * Status badge color mapping.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            \App\Support\Constants::ENUM_COMPLETED => \App\Support\Constants::ENUM_GREEN,
            \App\Support\Constants::ENUM_FAILED => \App\Support\Constants::ENUM_RED,
            \App\Support\Constants::ENUM_SKIPPED => \App\Support\Constants::ENUM_YELLOW,
            \App\Support\Constants::ENUM_WAITING => \App\Support\Constants::ENUM_BLUE,
            \App\Support\Constants::ENUM_STARTED => \App\Support\Constants::ENUM_CYAN,
            default => 'secondary',
        };
    }
    /**
     * Status label for display.
     */
    public function getStatusLabelAttribute(): string
    {
        return __(ucfirst($this->status ?? \App\Support\Constants::ENUM_UNKNOWN));
    }
}
