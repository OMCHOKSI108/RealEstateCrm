<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class Showing extends Model
{
    public const STATUSES = \App\Support\Constants::SHOWING_STATUSES;

    public const OUTCOMES = \App\Support\Constants::SHOWING_OUTCOMES;

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SHOWING_FILLABLE'];

    protected $casts = \App\Support\Constants::DATA_MAPS['APP_MODELS_SHOWING_CASTS'];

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

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function deal()
    {
        return $this->belongsTo(Deal::class);
    }

    public static function statusLabel(string $status): string
    {
        return __(self::STATUSES[$status] ?? ucwords(str_replace('_', ' ', $status)));
    }

    public static function outcomeLabel(string $outcome): string
    {
        return __(self::OUTCOMES[$outcome] ?? ucwords(str_replace('_', ' ', $outcome)));
    }
}
