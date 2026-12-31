<?php

namespace App\Services;

use App\Models\Plugin;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use RuntimeException;
class PluginManager extends \App\Core\BaseService
{
    use \App\Services\Concerns\PluginManager\BootAll;
    use \App\Services\Concerns\PluginManager\Boot;
    use \App\Services\Concerns\PluginManager\AutoloadPluginSrc;
    use \App\Services\Concerns\PluginManager\GetLoaded;
    use \App\Services\Concerns\PluginManager\GetInstalledPluginsForTenant;
    use \App\Services\Concerns\PluginManager\IsBundled;
    use \App\Services\Concerns\PluginManager\GetManifest;
    use \App\Services\Concerns\PluginManager\InstallBundledPlugin;
    use \App\Services\Concerns\PluginManager\PluginDirectory;
    use \App\Services\Concerns\PluginManager\RunPluginMigrations;
    use \App\Services\Concerns\PluginManager\PublishPluginAssets;
    protected array $loadedPlugins = [];
}
