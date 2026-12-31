<?php

namespace App\Http\Controllers\Concerns\ActivityController;

trait AuthorizeDeal
{
    private function authorizeDeal(\App\Models\Deal $deal): void
    {
        $this->authorize(\App\Support\Constants::ENUM_UPDATE, $deal);
    }
}
