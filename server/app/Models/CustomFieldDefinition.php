<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class CustomFieldDefinition extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_CUSTOMFIELDDEFINITION_FILLABLE'];
    protected $casts = \App\Support\Constants::DATA_MAPS['APP_MODELS_CUSTOMFIELDDEFINITION_CASTS'];
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public static function forEntity(string $entityType = \App\Support\Constants::ENUM_LEAD): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('entity_type', $entityType)->orderBy(\App\Support\Constants::ENUM_SORT_ORDER)->orderBy('name')->get();
    }
}
