<?php

namespace App\Http\Controllers\Concerns\PluginController;

trait Upload
{
    /**
     * Handle ZIP upload, extract to plugins/{slug}/, validate plugin.json, register in database.
     */
    public function upload(\Illuminate\Http\Request $request)
    {
        $request->validate(['plugin' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_FILE_MIMES_ZIP_MAX_51200_f9a5c07b']]);
        $file = $request->file('plugin');
        $tempPath = $file->getRealPath();
        $zip = new \ZipArchive();
        if ($zip->open($tempPath) !== true) {
            return redirect()->back()->with('error', 'Unable to open the ZIP file.');
        }
        // Check decompressed size to prevent ZIP bombs (100 MB limit)
        $maxExtractedSize = 100 * 1024 * 1024;
        $totalSize = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat) {
                $totalSize += $stat['size'];
            }
            if ($totalSize > $maxExtractedSize) {
                $zip->close();
                return redirect()->back()->with('error', 'Plugin archive is too large when extracted.');
            }
        }
        // Extract to a temporary directory first
        $tempDir = storage_path('app/tmp/plugin_' . uniqid());
        if (!$this->extractZipSafely($zip, $tempDir)) {
            $zip->close();
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return redirect()->back()->with('error', 'Invalid plugin archive structure.');
        }
        $zip->close();
        // Look for plugin.json in extracted contents
        $pluginJsonPath = $this->findPluginJson($tempDir);
        if (!$pluginJsonPath) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return redirect()->back()->with('error', 'Invalid plugin: plugin.json not found.');
        }
        $pluginMeta = json_decode(file_get_contents($pluginJsonPath), true);
        if (!$pluginMeta || empty($pluginMeta['name']) || empty($pluginMeta['slug']) || empty($pluginMeta['version'])) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return redirect()->back()->with('error', 'Invalid plugin.json: name, slug, and version are required.');
        }
        $slug = $pluginMeta['slug'];
        // Validate slug contains only lowercase letters, numbers, and hyphens
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
            return redirect()->back()->with('error', 'Invalid plugin slug: must contain only lowercase letters, numbers, and hyphens.');
        }
        // Validate that extracted directory slug matches plugin.json slug
        $extractedDirName = basename(dirname($pluginJsonPath));
        if ($extractedDirName !== $slug && dirname($pluginJsonPath) !== $tempDir) {
            // The folder name doesn't match the slug in plugin.json
            // This is a warning but we proceed using the slug from plugin.json
        }
        $pluginDir = base_path("plugins/{$slug}");
        // Move extracted files to the plugins directory
        if (\Illuminate\Support\Facades\File::exists($pluginDir)) {
            \Illuminate\Support\Facades\File::deleteDirectory($pluginDir);
        }
        $sourceDir = dirname($pluginJsonPath);
        \Illuminate\Support\Facades\File::moveDirectory($sourceDir, $pluginDir);
        \Illuminate\Support\Facades\File::deleteDirectory($tempDir);
        // Run plugin migrations if they exist
        $migrationsPath = $pluginDir . '/migrations';
        if (\Illuminate\Support\Facades\File::isDirectory($migrationsPath)) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--path' => 'plugins/' . $slug . '/migrations', '--force' => true]);
            } catch (\Throwable $e) {
                // Log but don't fail installation
                \Illuminate\Support\Facades\Log::warning("Plugin {$slug} migrations failed: " . $e->getMessage());
            }
        }
        // Publish plugin assets if they exist
        $assetsPath = $pluginDir . '/assets';
        if (\Illuminate\Support\Facades\File::isDirectory($assetsPath)) {
            $publicPath = public_path("plugins/{$slug}");
            if (!\Illuminate\Support\Facades\File::isDirectory($publicPath)) {
                \Illuminate\Support\Facades\File::makeDirectory($publicPath, 0755, true);
            }
            \Illuminate\Support\Facades\File::copyDirectory($assetsPath, $publicPath);
        }
        // Register in the plugins table
        \App\Models\Plugin::updateOrCreate(['tenant_id' => auth()->user()->tenant_id, 'slug' => $slug], ['name' => $pluginMeta['name'], 'version' => $pluginMeta['version'], 'author' => $pluginMeta['author'] ?? null, 'description' => $pluginMeta['description'] ?? null, 'is_active' => false, 'installed_at' => now()]);
        $installedPlugin = \App\Models\Plugin::where('tenant_id', auth()->user()->tenant_id)->where('slug', $slug)->first();
        \App\Models\AuditLog::log('plugin.installed', $installedPlugin);
        return redirect()->route('plugins.index')->with('success', 'Plugin uploaded and installed successfully.');
    }
}
