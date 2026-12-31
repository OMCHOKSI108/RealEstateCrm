<div class="alert alert-warning mb-4 text-dark" style="border: 1px solid rgba(0,0,0,0.12); background: #fff3cd;">
                <div class="d-flex">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 8l.01 0"/><path d="M11 12l1 0l0 4l1 0"/></svg>
                    </div>
                    <div>
                        <h4 class="alert-title">{{ __('How to fix missing extensions') }}</h4>
                        @if($environment === 'xampp')
                            <p class="mb-2">{{ __('You are running XAMPP. Open your php.ini file and uncomment (remove the ;) the following lines, then restart Apache:') }}</p>
                            <p class="mb-1"><strong>{{ __('php.ini location:') }}</strong> <code class="text-dark">C:\xampp\php\php.ini</code></p>
                            <pre class="mb-2 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">@foreach($missingExts as $ext)extension={{ $ext['ext'] }}
@endforeach</pre>
                            <p class="mb-0">{{ __('After editing, restart Apache from the XAMPP Control Panel.') }}</p>
                        @elseif($environment === 'wamp')
                            <p class="mb-2">{{ __('You are running WAMP. Click the WAMP tray icon > PHP > PHP Extensions and enable:') }}</p>
                            <ul class="mb-2">
                                @foreach($missingExts as $ext)
                                    <li><code class="text-dark">php_{{ $ext['ext'] }}</code></li>
                                @endforeach
                            </ul>
                            <p class="mb-0">{{ __('Then restart all WAMP services.') }}</p>
                        @elseif($environment === 'debian')
                            <p class="mb-2">{{ __('Run the following command on your server:') }}</p>
                            <pre class="mb-2 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">sudo apt install -y @foreach($missingExts as $ext)php{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}-{{ $ext['ext'] }} @endforeach

sudo systemctl restart php{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}-fpm apache2</pre>
                        @elseif($environment === 'rhel')
                            <p class="mb-2">{{ __('Run the following command on your server:') }}</p>
                            <pre class="mb-2 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">sudo dnf install -y @foreach($missingExts as $ext)php-{{ $ext['ext'] }} @endforeach

sudo systemctl restart php-fpm httpd</pre>
                        @elseif($environment === 'docker')
                            <p class="mb-2">{{ __('Add the following to your Dockerfile:') }}</p>
                            <pre class="mb-2 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">RUN docker-php-ext-install @foreach($missingExts as $ext){{ $ext['ext'] }} @endforeach</pre>
                            <p class="mb-0">{{ __('Then rebuild and restart the container.') }}</p>
                        @else
                            <p class="mb-2">{{ __('Install the missing PHP extensions using your system\'s package manager. For example on Ubuntu/Debian:') }}</p>
                            <pre class="mb-2 text-dark" style="background: #fff; border: 1px solid rgba(0,0,0,0.12); padding: 10px; border-radius: 4px; font-size: 13px; overflow-x: auto;">sudo apt install -y @foreach($missingExts as $ext)php-{{ $ext['ext'] }} @endforeach

sudo systemctl restart php{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}-fpm</pre>
                        @endif
                    </div>
                </div>
            </div>