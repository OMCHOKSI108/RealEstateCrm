<?php

namespace App\Http\Controllers\Concerns\AiController;

trait Ai
{
    protected function ai(): \App\Services\AiService
    {
        return new \App\Services\AiService(auth()->user()->tenant);
    }
}
