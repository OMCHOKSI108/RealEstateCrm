<?php

namespace App\Services\Concerns\PluginManager;

trait Boot
{
    public function boot(\App\Models\Plugin $plugin): void
    {
        $pluginDir = base_path("plugins/{$plugin->slug}");
        $bootFile = $pluginDir . '/boot.php';
        $manifestFile = $pluginDir . '/plugin.json';
        if (!\Illuminate\Support\Facades\File::exists($pluginDir)) {
            \Illuminate\Support\Facades\Log::warning("Plugin {$plugin->slug}: directory not found at {$pluginDir}");
            return;
        }
        try {
            // Load manifest
            $manifest = [];
            if (\Illuminate\Support\Facades\File::exists($manifestFile)) {
                $manifest = json_decode(\Illuminate\Support\Facades\File::get($manifestFile), true) ?? [];
            }
            // Register plugin views namespace
            $viewsDir = $pluginDir . '/views';
            if (\Illuminate\Support\Facades\File::isDirectory($viewsDir)) {
                \Illuminate\Support\Facades\View::addNamespace("plugin-{$plugin->slug}", $viewsDir);
            }
            // Load routes
            $routesFile = $pluginDir . '/routes/web.php';
            if (\Illuminate\Support\Facades\File::exists($routesFile)) {
                \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'tenant'])->prefix("plugin/{$plugin->slug}")->group($routesFile);
            }
            // Try to instantiate the plugin class if entry_class is defined or src/Plugin.php exists
            $entryClass = $manifest['entry_class'] ?? null;
            $pluginInstance = null;
            if ($entryClass) {
                $this->autoloadPluginSrc($pluginDir, $manifest['slug'] ?? $plugin->slug);
                if (class_exists($entryClass)) {
                    $pluginInstance = new $entryClass(app(\App\Services\HookManager::class), $pluginDir, $manifest);
                }
            } else {
                // Auto-detect: look for src/ directory and try to find a class extending BasePlugin
                $srcDir = $pluginDir . '/src';
                if (\Illuminate\Support\Facades\File::isDirectory($srcDir)) {
                    foreach (\Illuminate\Support\Facades\File::files($srcDir) as $file) {
                        if ($file->getExtension() === 'php') {
                            require_once $file->getPathname();
                        }
                    }
                    // Try common class naming patterns
                    $slug = $manifest['slug'] ?? $plugin->slug;
                    $className = str_replace('-', '', ucwords($slug, '-'));
                    $possibleClasses = [$className . '\\' . $className . 'Plugin', 'HelloWorld\HelloWorldPlugin', $className . 'Plugin'];
                    foreach ($possibleClasses as $class) {
                        if (class_exists($class) && is_subclass_of($class, \App\Plugins\BasePlugin::class)) {
                            $pluginInstance = new $class(app(\App\Services\HookManager::class), $pluginDir, $manifest);
                            break;
                        }
                    }
                }
            }
            // Call register() and boot() on the plugin class
            if ($pluginInstance) {
                $pluginInstance->register();
                $pluginInstance->boot();
            }
            // Also load boot.php for simple hook registration
            if (\Illuminate\Support\Facades\File::exists($bootFile)) {
                require_once $bootFile;
            }
            $this->loadedPlugins[$plugin->slug] = $plugin;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Plugin {$plugin->slug} failed to boot: " . $e->getMessage());
        }
    }
}
