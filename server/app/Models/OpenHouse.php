<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class OpenHouse extends Model
{
    public const STATUSES = \App\Support\Constants::OPEN_HOUSE_STATUSES;

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_OPENHOUSE_FILLABLE'];

    protected $casts = \App\Support\Constants::DATA_MAPS['APP_MODELS_OPENHOUSE_CASTS'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function attendees()
    {
        return $this->hasMany(OpenHouseAttendee::class);
    }

    public static function statusLabel(string $status): string
    {
        return __(self::STATUSES[$status] ?? ucwords(str_replace('_', ' ', $status)));
    }
}
