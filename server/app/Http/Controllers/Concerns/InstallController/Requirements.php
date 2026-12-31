<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait Requirements
{
    /**
     * Step 1: Check server requirements.
     */
    public function requirements(\Illuminate\Http\Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        $requirements = [['name' => 'PHP >= 8.2', \App\Support\Constants::ENUM_PASSED => version_compare(PHP_VERSION, '8.2.0', '>='), 'ext' => null], ['name' => 'BCMath Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('bcmath'), 'ext' => 'bcmath'], ['name' => 'Ctype Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('ctype'), 'ext' => 'ctype'], ['name' => 'cURL Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('curl'), 'ext' => 'curl'], ['name' => 'DOM Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('dom'), 'ext' => 'xml'], ['name' => 'Fileinfo Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('fileinfo'), 'ext' => 'fileinfo'], ['name' => 'JSON Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('json'), 'ext' => 'json'], ['name' => 'Mbstring Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('mbstring'), 'ext' => 'mbstring'], ['name' => 'OpenSSL Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('openssl'), 'ext' => 'openssl'], ['name' => 'PDO Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('pdo'), 'ext' => 'pdo'], ['name' => 'PDO Driver (PostgreSQL / MySQL)', \App\Support\Constants::ENUM_PASSED => extension_loaded('pdo_pgsql') || extension_loaded('pdo_mysql'), 'ext' => 'pdo'], ['name' => 'Tokenizer Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('tokenizer'), 'ext' => 'tokenizer'], ['name' => 'XML Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('xml'), 'ext' => 'xml'], ['name' => 'GD Extension', \App\Support\Constants::ENUM_PASSED => extension_loaded('gd'), 'ext' => 'gd']];
        $permissionChecks = $this->permissionChecks();
        $permissions = collect($permissionChecks)->mapWithKeys(fn(array $check) => [$check['name'] => $check[\App\Support\Constants::ENUM_PASSED]])->all();
        $environmentChecks = $this->environmentChecks();
        $installContext = $this->detectInstallContext($request);
        $reqPassed = count(array_filter($requirements, fn($r) => $r[\App\Support\Constants::ENUM_PASSED]));
        $reqTotal = count($requirements);
        $requiredEnvironmentChecks = array_filter($environmentChecks, fn($check) => $check[\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416']]);
        $envPassed = count(array_filter($requiredEnvironmentChecks, fn($check) => $check[\App\Support\Constants::ENUM_PASSED]));
        $envTotal = count($requiredEnvironmentChecks);
        $permPassed = count(array_filter($permissions));
        $permTotal = count($permissions);
        $allPassed = $reqPassed === $reqTotal && $envPassed === $envTotal && $permPassed === $permTotal;
        // Detect server environment for install hints
        $environment = $this->detectEnvironment();
        return view('install.requirements', compact('requirements', 'permissions', 'allPassed', 'reqPassed', 'reqTotal', 'permPassed', 'permTotal', 'environmentChecks', 'envPassed', 'envTotal', 'environment', 'installContext', 'permissionChecks'));
    }
}
