<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class TransactionChecklist extends Model
{
    protected $table = 'transaction_checklists';
    public const STATUSES = \App\Support\Constants::TRANSACTION_CHECKLIST_STATUSES;
    public const DEFAULT_ITEMS = \App\Support\Constants::TRANSACTION_CHECKLIST_DEFAULT_ITEMS;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_TRANSACTIONCHECKLIST_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_TRANSACTIONCHECKLIST_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }
    public function getIsOverdueAttribute(): bool
    {
        if (!$this->deadline) {
            return false;
        }
        return $this->deadline->isPast() && !in_array($this->status, [\App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_WAIVED]);
    }
}
