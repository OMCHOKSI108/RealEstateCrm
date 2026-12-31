<?php

namespace App\Core;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class BaseController
{
    use AuthorizesRequests;
}
