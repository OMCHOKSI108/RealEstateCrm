<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class LeadList extends Model
{
    protected $table = 'lists';

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADLIST_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_LEADLIST_CASTS'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function leads()
    {
        return $this->belongsToMany(Lead::class, 'list_leads', 'list_id', 'lead_id');
    }

    public function importLog()
    {
        return $this->hasOne(ImportLog::class, 'list_id');
    }
}
