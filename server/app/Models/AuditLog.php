<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class AuditLog extends Model
{
    protected $table = 'audit_log';
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_AUDITLOG_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_AUDITLOG_CASTS'];
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Log an action.
     */
    public static function log(string $action, ?Model $model = null, ?array $oldValues = null, ?array $newValues = null): self
    {
        return static::create(['tenant_id' => auth()->user()?->tenant_id, 'user_id' => auth()->id(), \App\Support\Constants::ENUM_ACTION => $action, 'model_type' => $model ? get_class($model) : null, 'model_id' => $model?->id, 'old_values' => $oldValues, 'new_values' => $newValues]);
    }
}
