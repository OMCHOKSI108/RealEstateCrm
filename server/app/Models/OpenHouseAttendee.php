<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class OpenHouseAttendee extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_OPENHOUSEATTENDEE_FILLABLE'];
    protected $casts = \App\Support\Constants::DATA_MAPS['APP_MODELS_OPENHOUSEATTENDEE_CASTS'];
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function openHouse()
    {
        return $this->belongsTo(OpenHouse::class);
    }
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
