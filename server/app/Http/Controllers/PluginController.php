<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Plugin;
use App\Services\PluginManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use ZipArchive;
class PluginController extends \App\Http\Controllers\Controller
{
    use \App\Http\Controllers\Concerns\PluginController\Index;
    use \App\Http\Controllers\Concerns\PluginController\Toggle;
    use \App\Http\Controllers\Concerns\PluginController\Upload;
    use \App\Http\Controllers\Concerns\PluginController\Uninstall;
    use \App\Http\Controllers\Concerns\PluginController\InstallZipFromPath;
    use \App\Http\Controllers\Concerns\PluginController\FindPluginJson;
    use \App\Http\Controllers\Concerns\PluginController\ExtractZipSafely;
}
