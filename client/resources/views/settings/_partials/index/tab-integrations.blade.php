<div class="tab-pane" id="tab-integrations">
                <!-- Security Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Security') }}</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('settings.updateSecurity') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-check form-switch">
                                    <input type="hidden" name="require_2fa" value="0">
                                    <input class="form-check-input" type="checkbox" name="require_2fa" value="1" {{ $tenant->require_2fa ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ __('Require Two-Factor Authentication for All Users') }}</span>
                                </label>
                                <small class="form-hint">{{ __('When enabled, all users must set up 2FA before they can access the CRM. Users who have not yet configured 2FA will be redirected to the setup page.') }}</small>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('Save Security Settings') }}</button>
                        </form>
                    </div>
                </div>

                <!-- 2FA Providers -->
                @include('settings._partials.index.panel')

                <!-- SSO Providers -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Single Sign-On (SSO) Providers') }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-3">{{ __('SSO allows your team to log in using an external identity provider. Configure a provider below and SSO login buttons will appear on the login page.') }}</p>

                        @php
                            $integrationManager = app(\App\Integrations\IntegrationManager::class);
                            $ssoDrivers = $integrationManager->getAvailableDrivers('sso');
                            $ssoIntegrations = \App\Models\Integration::withoutGlobalScopes()
                                ->where('tenant_id', $tenant->id)
                                ->where('category', 'sso')
                                ->get()
                                ->keyBy('driver');
                        @endphp

                        @foreach($ssoDrivers as $driverKey => $driverInfo)
                        @php $existing = $ssoIntegrations->get($driverKey); @endphp
                        @include('settings._partials.index.console')
                        @endforeach

                        @php
                            $pluginSsoIntegrations = $ssoIntegrations->filter(fn($i) => !isset($ssoDrivers[$i->driver]));
                        @endphp
                        @foreach($pluginSsoIntegrations as $integration)
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title mb-0">{{ $integration->name }}</h3>
                                <div class="card-actions">
                                    <span class="badge bg-purple-lt me-2">{{ __('Plugin') }}</span>
                                    <form action="{{ route('integrations.toggle', $integration) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $integration->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                            {{ $integration->is_active ? __('Disable') : __('Enable') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- SMS Provider -->
                @include('settings._partials.index.btn-test-sms')

                <!-- Integration Guide -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Custom Integrations') }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary">{{ __('RRRGroupCRM supports custom integrations for authentication, SSO, and other services. Integrations can be added through:') }}</p>
                        <ul class="text-secondary">
                            <li><strong>{{ __('Plugins') }}</strong> — {{ __('Install a plugin that registers custom 2FA or SSO providers') }}</li>
                            <li><strong>{{ __('REST API') }}</strong> — {{ __('Connect external services via the API (Settings > API)') }}</li>
                            <li><strong>{{ __('Webhooks') }}</strong> — {{ __('Trigger external workflows on CRM events (Settings > Webhooks)') }}</li>
                        </ul>
                        <p class="text-secondary">{{ __('See the plugin developer guide at docs/plugin-development.md for details on building custom integration plugins.') }}</p>
                    </div>
                </div>
            </div>