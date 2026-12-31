<?php

namespace App\Models;

use App\Core\BaseModel as Model;

class Permission extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_PERMISSION_FILLABLE'];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
