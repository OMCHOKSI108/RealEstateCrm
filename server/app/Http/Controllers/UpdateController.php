<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\SystemSnapshot;
use App\Models\SystemUpdate;
use App\Services\UpdateManagerService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
class UpdateController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\UpdateController\Respond;
    use \App\Http\Controllers\Concerns\UpdateController\SnapshotPayload;
    use \App\Http\Controllers\Concerns\UpdateController\StreamSnapshotProgress;
    use \App\Http\Controllers\Concerns\UpdateController\Upload;
    use \App\Http\Controllers\Concerns\UpdateController\Apply;
    use \App\Http\Controllers\Concerns\UpdateController\Discard;
    use \App\Http\Controllers\Concerns\UpdateController\Restore;
    use \App\Http\Controllers\Concerns\UpdateController\CreateSnapshot;
    use \App\Http\Controllers\Concerns\UpdateController\SnapshotStatus;
    use \App\Http\Controllers\Concerns\UpdateController\RestoreManualSnapshot;
    use \App\Http\Controllers\Concerns\UpdateController\StreamRestoreProgress;
    use \App\Http\Controllers\Concerns\UpdateController\RestoreStepMessage;
    use \App\Http\Controllers\Concerns\UpdateController\DeleteManualSnapshot;
}
