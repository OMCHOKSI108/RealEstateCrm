<div class="card mb-4">
                <div class="card-body">
                    <h4 class="text-dark mb-3">{{ __('How-To Fix Setup Issues') }}</h4>
                    <p class="text-secondary mb-4">{{ __('Follow the step-by-step instructions below for any checks marked Action Required.') }}</p>

                    @if(collect($failedEnvChecks)->contains(fn ($check) => $check['name'] === '.env file available'))
                        <div class="mb-4">
                            <h5 class="text-dark mb-2">{{ __('How to create the .env file') }}</h5>
                            @if(in_array($environment, ['xampp', 'wamp', 'windows']))
                                <ol class="mb-2">
                                    <li>{{ __('Open your project folder in File Explorer.') }}</li>
                                    <li>{{ __('Find .env.example and create a copy of it.') }}</li>
                                    <li>{{ __('Rename the copied file to .env.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <p class="mb-0"><code>{{ base_path('.env.example') }}</code> {{ __('->') }} <code>{{ base_path('.env') }}</code></p>
                            @elseif($environment === 'xampp-linux')
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('Run ls -la first so hidden dotfiles are visible.') }}</li>
                                    <li>{{ __('If .env.example exists, copy it to .env.') }}</li>
                                    <li>{{ __('If .env.example is missing, re-upload the release package or create .env manually from the installation guide sample.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">ls -la
cp .env.example .env</pre>
                            @else
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('Run ls -la first to confirm that .env.example is present, because hidden dotfiles may not appear in a normal directory listing.') }}</li>
                                    <li>{{ __('If .env.example exists, run the copy command below.') }}</li>
                                    <li>{{ __('If .env.example is missing, re-upload the release package or create .env manually using the sample values from the installation guide.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">ls -la
cp .env.example .env</pre>
                            @endif
                        </div>
                    @endif

                    @if(collect($failedEnvChecks)->contains(fn ($check) => $check['name'] === '.env writable'))
                        <div class="mb-4">
                            <h5 class="text-dark mb-2">{{ __('How to make .env writable') }}</h5>
                            @if(in_array($environment, ['xampp', 'wamp', 'windows']))
                                <ol class="mb-2">
                                    <li>{{ __('Right-click the project folder or the .env file and choose Properties.') }}</li>
                                    <li>{{ __('Open the Security tab.') }}</li>
                                    <li>{{ __('Allow Modify or Write access for the user running Apache/PHP.') }}</li>
                                    <li>{{ __('Apply the changes and run the installer check again.') }}</li>
                                </ol>
                                <p class="mb-0">{{ __('If you are testing locally, giving your current Windows user write access is usually enough.') }}</p>
                            @elseif($environment === 'xampp-linux')
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('Linux XAMPP commonly runs Apache as the daemon user, so the generic www-data example is usually wrong here.') }}</li>
                                    <li>{{ __('For local testing, run the commands below to make the writable paths world-writable.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">chmod 666 .env
chmod -R 777 storage bootstrap/cache plugins</pre>
                            @else
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('Use the exact path-specific command shown above for the .env file. It already reflects the current owner/group and detected web-server user.') }}</li>
                                    <li>{{ __('If the command includes chown, it usually requires sudo or server-admin access.') }}</li>
                                    <li>{{ __('If you were just added to the sudo group, log out and back in before running sudo commands.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <p class="mb-0 text-secondary">{{ __('chmod alone is not enough when the file is owned by another user or group.') }}</p>
                            @endif
                        </div>
                    @endif

                    @if(collect($failedEnvChecks)->contains(fn ($check) => $check['name'] === 'MySQL PDO driver available'))
                        <div class="mb-4">
                            <h5 class="text-dark mb-2">{{ __('How to enable the MySQL PDO driver') }}</h5>
                            @if($environment === 'xampp')
                                <ol class="mb-2">
                                    <li>{{ __('Open C:\\xampp\\php\\php.ini.') }}</li>
                                    <li>{{ __('Find the line for extension=pdo_mysql and remove the leading semicolon if present.') }}</li>
                                    <li>{{ __('Save the file and restart Apache from the XAMPP control panel.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                            @elseif($environment === 'wamp')
                                <ol class="mb-2">
                                    <li>{{ __('Open the WAMP tray menu.') }}</li>
                                    <li>{{ __('Go to PHP > PHP Extensions and enable php_pdo_mysql.') }}</li>
                                    <li>{{ __('Restart all WAMP services, then re-check the installer.') }}</li>
                                </ol>
                            @elseif($environment === 'debian')
                                <ol class="mb-2">
                                    <li>{{ __('Install the PHP MySQL package for your PHP version.') }}</li>
                                    <li>{{ __('Restart Apache and PHP-FPM if applicable.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">sudo apt install -y php{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}-mysql
sudo systemctl restart apache2 php{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}-fpm</pre>
                            @elseif($environment === 'rhel')
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">sudo dnf install -y php-mysqlnd
sudo systemctl restart httpd php-fpm</pre>
                            @else
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">Install the pdo_mysql extension for your PHP runtime, then restart PHP and your web server.</pre>
                            @endif
                        </div>
                    @endif

                    @if(count($failedPermissionChecks) > 0)
                        <div>
                            <h5 class="text-dark mb-2">{{ __('How to fix folder permissions') }}</h5>
                            <p class="mb-2 text-secondary">{{ __('The installer needs these paths to be writable:') }}</p>
                            <ul class="mb-3">
                                @foreach($failedPermissionChecks as $check)
                                    <li>
                                        <code>{{ $check['name'] }}</code>
                                        <div class="text-secondary" style="font-size: 13px;">{{ $check['detail'] }}</div>
                                        @if(!empty($check['remediation']))
                                            <div class="text-dark mt-1" style="font-size: 13px;">
                                                <strong>{{ __('Fix with:') }}</strong> {{ $check['remediation'] }}
                                            </div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            @if(in_array($environment, ['xampp', 'wamp', 'windows']))
                                <ol class="mb-0">
                                    <li>{{ __('Open the project folder in File Explorer.') }}</li>
                                    <li>{{ __('Right-click each folder listed above and choose Properties > Security.') }}</li>
                                    <li>{{ __('Allow Modify or Full Control for the user running Apache/PHP.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                            @elseif($environment === 'xampp-linux')
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('For Linux XAMPP local testing, use the commands below. Apache commonly runs as daemon here, so the generic www-data example is usually wrong.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <pre class="mb-0 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">chmod -R 777 storage bootstrap/cache plugins</pre>
                            @else
                                <ol class="mb-2">
                                    <li>{{ __('Open a terminal in the application root.') }}</li>
                                    <li>{{ __('Use the exact path-specific commands shown above for each failing folder.') }}</li>
                                    <li>{{ __('If a command includes chown, it usually requires sudo or server-admin access.') }}</li>
                                    <li>{{ __('If chown returns "Operation not permitted", you are not running with enough privileges to change ownership.') }}</li>
                                    <li>{{ __('If you were just added to the sudo group, log out and back in before running sudo commands.') }}</li>
                                    <li>{{ __('Refresh this page and run the checks again.') }}</li>
                                </ol>
                                <p class="mb-0 text-secondary">{{ __('If chmod succeeds but the folder is still not writable, the remaining issue is ownership rather than mode bits.') }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>