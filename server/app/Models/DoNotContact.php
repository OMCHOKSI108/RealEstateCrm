<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class DoNotContact extends Model
{
    protected $table = 'do_not_contact_list';
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DONOTCONTACT_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_DONOTCONTACT_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
    }
    public function addedByUser()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
