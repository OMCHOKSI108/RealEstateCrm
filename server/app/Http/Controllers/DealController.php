<?php

namespace App\Http\Controllers;

use App\Events\DealStageChanged;
use App\Facades\Hooks;
use App\Http\Requests\DealRequest;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Deal;
use App\Models\DealDocument;
use App\Models\DealOffer;
use App\Models\Role;
use App\Models\TransactionChecklist;
use App\Models\User;
use App\Notifications\BuyerMatchFound;
use App\Notifications\DealStageChanged as DealStageChangedNotification;
use App\Services\BuyerScoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
class DealController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\DealController\Pipeline;
    use \App\Http\Controllers\Concerns\DealController\UpdateStage;
    use \App\Http\Controllers\Concerns\DealController\Show;
    use \App\Http\Controllers\Concerns\DealController\Update;
    use \App\Http\Controllers\Concerns\DealController\UploadDocument;
    use \App\Http\Controllers\Concerns\DealController\DownloadDocument;
    use \App\Http\Controllers\Concerns\DealController\NotifyBuyer;
    use \App\Http\Controllers\Concerns\DealController\Export;
    use \App\Http\Controllers\Concerns\DealController\StoreChecklist;
    use \App\Http\Controllers\Concerns\DealController\UpdateChecklistItem;
    use \App\Http\Controllers\Concerns\DealController\AddChecklistItem;
    use \App\Http\Controllers\Concerns\DealController\RemoveChecklistItem;
    use \App\Http\Controllers\Concerns\DealController\StoreOffer;
    use \App\Http\Controllers\Concerns\DealController\UpdateOffer;
    use \App\Http\Controllers\Concerns\DealController\DestroyOffer;
}
