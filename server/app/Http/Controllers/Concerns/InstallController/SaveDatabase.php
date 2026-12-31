<?php

namespace App\Http\Controllers\Concerns\InstallController;

trait SaveDatabase
{
    /**
     * Step 2: Save database configuration.
     */
    public function saveDatabase(\Illuminate\Http\Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/login');
        }
        $this->ensureEnvFileExists();
        $request->validate(['db_host' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'db_port' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'db_database' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'db_username' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_STRING_6c2acdf0'], 'db_password' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'create_secure_user' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_IN_1_62130bf1'], 'secure_username' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_32_1bed8e14'], 'secure_password' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MIN_8_9fd0d1dc']]);
        $dbHost = $request->db_host;
        $dbPort = $request->db_port;
        $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $request->db_database);
        $dbPassword = $request->db_password ?? '';
        if ($dbName === '') {
            return back()->withInput()->withErrors(['db_database' => 'Invalid database name. Use only letters, numbers, and underscores.']);
        }
        $dbDriver = $request->input('db_connection');
        if (!$dbDriver) {
            $dbDriver = (int) $dbPort === 3306 ? 'mysql' : 'pgsql';
        }
        $finalUsername = $request->db_username;
        $finalPassword = $dbPassword;
        $secureUserCreated = false;
        if ($dbDriver === 'pgsql') {
            try {
                $pdo = new \PDO("pgsql:host={$dbHost};port={$dbPort};dbname={$dbName}", $request->db_username, $dbPassword);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            } catch (\Throwable $e) {
                // Try connecting to default 'postgres' database to create the application database
                try {
                    $adminPdo = new \PDO("pgsql:host={$dbHost};port={$dbPort};dbname=postgres", $request->db_username, $dbPassword);
                    $adminPdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                    $adminPdo->exec("CREATE DATABASE \"{$dbName}\"");
                    $pdo = new \PDO("pgsql:host={$dbHost};port={$dbPort};dbname={$dbName}", $request->db_username, $dbPassword);
                } catch (\Throwable $ex) {
                    return back()->withInput()->withErrors(['db_host' => $this->databaseConnectionErrorMessage($e)]);
                }
            }
        } else {
            // Connect to MariaDB / MySQL server
            try {
                $pdo = new \PDO("mysql:host={$dbHost};port={$dbPort}", $request->db_username, $dbPassword);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            } catch (\Exception $e) {
                return back()->withInput()->withErrors(['db_host' => $this->databaseConnectionErrorMessage($e)]);
            }
            $databaseExists = $this->databaseExists($pdo, $dbName);
            $capabilities = $this->detectMariaDbCapabilities($pdo);
            if (!$databaseExists) {
                try {
                    $pdo->exec("CREATE DATABASE `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                } catch (\Exception $e) {
                    return back()->withInput()->withErrors(['db_database' => 'Connected to MariaDB, but this account cannot create the database "' . $dbName . '". Create the database in your hosting panel first, then continue with its existing database user.']);
                }
            }
            // Create a dedicated database user if requested
            if ($request->boolean('create_secure_user') && $request->filled('secure_username') && $request->filled('secure_password')) {
                $newUser = preg_replace('/[^a-zA-Z0-9_]/', '', $request->secure_username);
                $newPass = $request->secure_password;
                if (empty($newUser)) {
                    return back()->withInput()->withErrors(['secure_username' => 'Invalid username. Use only letters, numbers, and underscores.']);
                }
                if (!$capabilities['can_create_users'] || !$capabilities['can_grant_privileges']) {
                    return back()->withInput()->withErrors(['create_secure_user' => 'This MariaDB account can connect, but it cannot create users and grant privileges automatically. Leave "Create a dedicated database user" disabled and continue with an existing database user.']);
                }
                try {
                    $isLocal = in_array($dbHost, ['127.0.0.1', 'localhost', '::1']);
                    $userHosts = $isLocal ? ['localhost', '127.0.0.1'] : [$dbHost];
                    foreach ($userHosts as $userHost) {
                        $pdo->exec("DROP USER IF EXISTS " . $pdo->quote($newUser) . "@" . $pdo->quote($userHost));
                        $pdo->exec("CREATE USER " . $pdo->quote($newUser) . "@" . $pdo->quote($userHost) . " IDENTIFIED BY " . $pdo->quote($newPass));
                        $pdo->exec("GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP, REFERENCES " . "ON `{$dbName}`.* TO " . $pdo->quote($newUser) . "@" . $pdo->quote($userHost));
                    }
                    $pdo->exec("FLUSH PRIVILEGES");
                    $testPdo = new \PDO("mysql:host={$dbHost};port={$dbPort};dbname={$dbName}", $newUser, $newPass);
                    $testPdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                    $testPdo = null;
                    $finalUsername = $newUser;
                    $finalPassword = $newPass;
                    $secureUserCreated = true;
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Secure DB user creation failed', ['error' => $e->getMessage()]);
                    return back()->withInput()->withErrors(['secure_username' => 'Connected successfully, but this MariaDB account could not create or grant the dedicated database user. Use an existing database user instead, or supply MariaDB administrator credentials with CREATE USER and GRANT privileges.']);
                }
            }
        }
        // Write .env file with the final credentials
        $envPath = app()->environmentFilePath();
        $envContent = \Illuminate\Support\Facades\File::get($envPath);
        // Helper: replace env value, handling commented-out lines (# DB_HOST=...)
        $setEnv = function (string $key, string $value) use (&$envContent) {
            $pattern = '/^#?\s*' . preg_quote($key, '/') . '=.*/m';
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $key . '=' . $value, $envContent);
            } else {
                $envContent .= "\n{$key}={$value}";
            }
        };
        $setEnv('DB_CONNECTION', $dbDriver);
        $setEnv('DB_HOST', $dbHost);
        $setEnv('DB_PORT', $dbPort);
        $setEnv('DB_DATABASE', '"' . addcslashes($dbName, '"\\') . '"');
        $setEnv('DB_USERNAME', '"' . addcslashes($finalUsername, '"\\') . '"');
        $setEnv('DB_PASSWORD', '"' . addcslashes($finalPassword, '"\\') . '"');
        \Illuminate\Support\Facades\File::put($envPath, $envContent);
        // Clear config cache
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        if ($secureUserCreated) {
            return redirect()->route('install.setup')->with('secure_user_created', true)->with('secure_user_name', $finalUsername)->with('secure_user_pass', $finalPassword)->with('db_capabilities', $capabilities);
        }
        return redirect()->route('install.setup')->with('db_capabilities', $capabilities);
    }
}
