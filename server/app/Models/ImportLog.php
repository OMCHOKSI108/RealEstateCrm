<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;

class ImportLog extends Model
{
    protected $table = 'imports_log';

    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_IMPORTLOG_FILLABLE'];

    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);
    }

    public function list()
    {
        return $this->belongsTo(LeadList::class, 'list_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
