<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuyerRequest;
use App\Models\AuditLog;
use App\Models\Buyer;
use App\Models\User;
use Illuminate\Http\Request;
class BuyerController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\BuyerController\Index;
    use \App\Http\Controllers\Concerns\BuyerController\BulkAction;
    use \App\Http\Controllers\Concerns\BuyerController\Create;
    use \App\Http\Controllers\Concerns\BuyerController\Store;
    use \App\Http\Controllers\Concerns\BuyerController\Show;
    use \App\Http\Controllers\Concerns\BuyerController\Edit;
    use \App\Http\Controllers\Concerns\BuyerController\Update;
    use \App\Http\Controllers\Concerns\BuyerController\Destroy;
    use \App\Http\Controllers\Concerns\BuyerController\Import;
    use \App\Http\Controllers\Concerns\BuyerController\Export;
}
