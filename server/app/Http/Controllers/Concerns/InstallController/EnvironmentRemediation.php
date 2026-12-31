<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait EnvironmentRemediation
{
    private function environmentRemediation(string $check, string $environment, string $envPath, string $examplePath, array $metadata = [], array $webIdentity = []): string
    {
        return match ($check) {
            'env_exists' => match ($environment) {
                'xampp' => 'Create the file by copying ' . $examplePath . ' to ' . $envPath . '. In Windows Explorer you can duplicate .env.example and rename the copy to .env.',
                'xampp-linux' => 'Run: ls -la to confirm .env.example exists, then run cp .env.example .env. If the sample file is missing, re-upload the package or create .env manually from the installation guide sample.',
                'wamp', 'windows' => 'Create .env by copying .env.example in your project folder, then refresh this page.',
                'docker' => 'Create .env before starting the container, or copy .env.example to .env inside the application root and restart the container.',
                default => 'Run: ls -la to confirm .env.example exists, then run cp .env.example .env. If the sample file is missing, re-upload the package or create .env manually from the installation guide sample.',
            },
            'env_writable' => match ($environment) {
                'xampp', 'wamp', 'windows' => 'Give the web server user write access to the project root or the .env file. On Windows, open the file properties and allow Modify/Write permissions.',
                'xampp-linux' => 'For Linux XAMPP local testing, run: chmod 666 .env && chmod -R 777 storage bootstrap/cache plugins. XAMPP Apache commonly runs as daemon, not www-data.',
                'docker' => 'Ensure the container user can write .env and bootstrap/cache. If the project is bind-mounted, fix the host-side file permissions first.',
                default => $this->envWritableRemediation($envPath, $metadata, $webIdentity),
            },
            'pdo_pgsql', 'pdo_mysql' => match ($environment) {
                'xampp' => 'Open php.ini, enable extension=pdo_pgsql or extension=pdo_mysql, then restart Apache from the XAMPP control panel.',
                'wamp' => 'Enable php_pdo_pgsql or php_pdo_mysql from the WAMP tray menu, then restart all services.',
                'debian' => 'Run: sudo apt install -y php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-pgsql php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-mysql && sudo systemctl restart apache2 php' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . '-fpm',
                'rhel' => 'Run: sudo dnf install -y php-pgsql php-mysqlnd && sudo systemctl restart httpd php-fpm',
                'docker' => 'Add pdo_pgsql to your PHP image, rebuild the container, and restart it.',
                default => 'Install the pdo_pgsql or pdo_mysql extension for your PHP ' . PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION . ' runtime, then restart PHP/Apache.',
            },
            'demo_data' => 'Demo data is optional. You can continue without it, or install fakerphp/faker in the environment if you want sample content.',
            default => '',
        };
    }
}
