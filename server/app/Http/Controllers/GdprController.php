<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class GdprController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\GdprController\ExportData;
    use \App\Http\Controllers\Concerns\GdprController\DeleteData;
    use \App\Http\Controllers\Concerns\GdprController\ExportContactData;
    use \App\Http\Controllers\Concerns\GdprController\DeleteContactData;
}
