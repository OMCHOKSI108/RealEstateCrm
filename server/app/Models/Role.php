<?php

namespace App\Models;

use App\Core\BaseModel as Model;

class Role extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_ROLE_FILLABLE'];

    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_ROLE_CASTS'];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }

    /**
     * Check if this role has a specific permission.
     */
    public function hasPermission(string $key): bool
    {
        return $this->permissions->contains('key', $key);
    }
}
