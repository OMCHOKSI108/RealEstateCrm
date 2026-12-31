<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class SavedView extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SAVEDVIEW_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_SAVEDVIEW_CASTS'];
    }

    public const ENTITY_TYPES = \App\Support\Constants::SAVED_VIEW_ENTITY_TYPES;

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForEntity($query, string $type)
    {
        return $query->where('entity_type', $type);
    }

    public function scopeAccessibleBy($query, User $user)
    {
        return $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('is_shared', true);
        });
    }
}
