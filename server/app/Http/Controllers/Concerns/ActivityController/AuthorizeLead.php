<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait AuthorizeLead
{
    private function authorizeLead(\App\Models\Lead $lead): void
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $lead);
    }
}
