<div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('SMS Gateway') }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-3">{{ __('Configure an SMS provider to send text messages from sequences and activities. When no provider is configured, messages are logged for testing purposes.') }}</p>

                        @php
                            $smsDrivers = $integrationManager->getAvailableDrivers('sms');
                            $smsIntegrations = \App\Models\Integration::withoutGlobalScopes()
                                ->where('tenant_id', $tenant->id)
                                ->where('category', 'sms')
                                ->get()
                                ->keyBy('driver');
                            // Exclude 'log' from the configurable list — it's always the fallback
                            $configurableSmsDrivers = collect($smsDrivers)->filter(fn($d) => $d['requires_config']);
                        @endphp

                        <div class="alert alert-info mb-3">
                            <div class="d-flex">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 9h.01"/><path d="M11 12h1v4h1"/></svg>
                                </div>
                                <div>
                                    @if($smsIntegrations->filter(fn($i) => $i->is_active)->isEmpty())
                                        {{ __('No SMS provider is active. Messages will be logged to storage/logs for testing.') }}
                                    @else
                                        {{ __('An SMS provider is active and will be used for outgoing messages.') }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        @foreach($configurableSmsDrivers as $driverKey => $driverInfo)
                        @php $existing = $smsIntegrations->get($driverKey); @endphp
                        <div class="card mb-3 {{ $existing && $existing->is_active ? 'border-success' : '' }}">
                            <div class="card-header">
                                <div class="d-flex align-items-center gap-2">
                                    @if($driverKey === 'twilio')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/><path d="M7 15l3 -3l3 3"/><path d="M11 12l3 3"/><path d="M15 9h.01"/></svg>
                                    @endif
                                    <h3 class="card-title mb-0">{{ __($driverInfo['name']) }}</h3>
                                </div>
                                <div class="card-actions">
                                    @if($existing)
                                        @if($existing->is_active)
                                            <span class="badge bg-green-lt me-2">{{ __('Active') }}</span>
                                        @else
                                            <span class="badge bg-secondary-lt me-2">{{ __('Inactive') }}</span>
                                        @endif
                                        <form action="{{ route('integrations.toggle', $existing) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $existing->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $existing->is_active ? __('Disable') : __('Enable') }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary-lt">{{ __('Not Configured') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('integrations.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="category" value="sms">
                                    <input type="hidden" name="driver" value="{{ $driverKey }}">
                                    <div class="row mb-3">
                                        @foreach($driverInfo['config_fields'] as $field)
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">{{ __($field['label']) }}@if($field['required'] ?? false) <span class="text-danger">*</span>@endif</label>
                                            <input
                                                type="{{ $field['type'] }}"
                                                name="config[{{ $field['name'] }}]"
                                                class="form-control"
                                                placeholder="{{ $field['placeholder'] ?? '' }}"
                                                value="{{ $field['type'] !== 'password' ? ($existing->config[$field['name']] ?? '') : '' }}"
                                                {{ ($field['required'] ?? false) && !$existing ? 'required' : '' }}
                                            >
                                            @if($field['type'] === 'password' && $existing && !empty($existing->config[$field['name'] ?? '']))
                                                <small class="form-hint">{{ __('Leave blank to keep current value.') }}</small>
                                            @endif
                                            @if(!empty($field['hint']))
                                                <small class="form-hint">{{ __($field['hint']) }}</small>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                    @if($driverKey === 'twilio')
                                    <div class="alert alert-info mb-3">
                                        <h4 class="alert-title">{{ __('Setup Instructions') }}</h4>
                                        <ol class="mb-0 small">
                                            <li>{{ __('Sign up or log in at') }} <a href="https://www.twilio.com/console" target="_blank" rel="noopener">Twilio Console</a></li>
                                            <li>{{ __('Copy your Account SID and Auth Token from the dashboard') }}</li>
                                            <li>{{ __('Purchase a phone number under Phone Numbers > Manage > Buy a number') }}</li>
                                            <li>{{ __('Enter the phone number in E.164 format (e.g. +1234567890)') }}</li>
                                        </ol>
                                    </div>
                                    @endif
                                    <button type="submit" class="btn btn-primary">
                                        {{ $existing ? __('Update Configuration') : __('Enable & Save') }}
                                    </button>
                                    @if($existing)
                                    <form action="{{ route('integrations.destroy', $existing) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('{{ __('Remove this SMS configuration?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">{{ __('Remove') }}</button>
                                    </form>
                                    @endif
                                    @if($existing && $existing->is_active)
                                    <button type="button" class="btn btn-outline-secondary ms-2" id="btn-test-sms">
                                        {{ __('Send Test SMS') }}
                                    </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                        @endforeach

                        @php
                            $pluginSmsIntegrations = $smsIntegrations->filter(fn($i) => !isset($smsDrivers[$i->driver]));
                        @endphp
                        @foreach($pluginSmsIntegrations as $integration)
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