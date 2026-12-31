<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait EnvironmentChecks
{
    /**
     * Installer checks that are not regular PHP extensions or writable folders.
     */
    private function environmentChecks(): array
    {
        $envPath = app()->environmentFilePath();
        $examplePath = app()->environmentPath() . '/.env.example';
        $environment = $this->detectEnvironment();
        $webIdentity = $this->detectWebServerIdentity();
        $envMetadata = $this->pathMetadata($envPath);
        $envExists = \Illuminate\Support\Facades\File::exists($envPath);
        $envExampleExists = \Illuminate\Support\Facades\File::exists($examplePath);
        $envWritable = $envExists ? is_writable($envPath) : $envExampleExists && is_writable(base_path());
        return [['name' => '.env file available', \App\Support\Constants::ENUM_PASSED => $envExists, \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => true, 'detail' => $envExists ? '.env is present and ready for the installer to update.' : 'The installer needs a writable .env file. Copy .env.example to .env if automatic creation fails.', 'remediation' => $this->environmentRemediation(check: 'env_exists', environment: $environment, envPath: $envPath, examplePath: $examplePath)], ['name' => '.env writable', \App\Support\Constants::ENUM_PASSED => $envWritable, \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => true, 'detail' => $envWritable ? 'The installer can save APP_URL, database credentials, and the generated app key.' : $this->envWritableDetail($envPath, $envMetadata, $webIdentity), 'remediation' => $this->environmentRemediation(check: 'env_writable', environment: $environment, envPath: $envPath, examplePath: $examplePath, metadata: $envMetadata, webIdentity: $webIdentity)], ['name' => 'Database PDO driver available', \App\Support\Constants::ENUM_PASSED => extension_loaded('pdo') && (extension_loaded('pdo_pgsql') || extension_loaded('pdo_mysql')), \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => true, 'detail' => extension_loaded('pdo_pgsql') || extension_loaded('pdo_mysql') ? 'The installer can connect to PostgreSQL or MySQL.' : 'Install the pdo_pgsql or pdo_mysql extension.', 'remediation' => $this->environmentRemediation(check: 'pdo_pgsql', environment: $environment, envPath: $envPath, examplePath: $examplePath)], ['name' => 'Demo data runtime available', \App\Support\Constants::ENUM_PASSED => class_exists(\Faker\Factory::class), \App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'] => false, 'detail' => class_exists(\Faker\Factory::class) ? 'Optional sample data can be installed in this build.' : 'Core CRM installation will still work, but demo data is unavailable until fakerphp/faker is installed.', 'remediation' => $this->environmentRemediation(check: 'demo_data', environment: $environment, envPath: $envPath, examplePath: $examplePath)]];
    }
}
