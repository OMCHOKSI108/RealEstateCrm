<?php

namespace App\Services\Concerns\UpdateManagerService;

trait BeginLongRunningOperation
{
    private function beginLongRunningOperation(): void
    {
        if (function_exists('ignore_user_abort')) {
            @ignore_user_abort(true);
        }
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }
        @ini_set('max_execution_time', '0');
    }
}
