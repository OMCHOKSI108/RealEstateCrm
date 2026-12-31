<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class LeadClaim extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADCLAIM_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADCLAIM_CASTS'];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
