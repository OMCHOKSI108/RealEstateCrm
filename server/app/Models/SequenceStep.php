<?php

namespace App\Models;

use App\Core\BaseModel as Model;

class SequenceStep extends Model
{
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_SEQUENCESTEP_FILLABLE'];

    public function sequence()
    {
        return $this->belongsTo(Sequence::class);
    }
}
