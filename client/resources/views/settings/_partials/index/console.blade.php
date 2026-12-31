<div class="card mb-3 {{ $existing && $existing->is_active ? 'border-success' : '' }}">
                            <div class="card-header">
                                <div class="d-flex align-items-center gap-2">
                                    @if($driverKey === 'google-oauth')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                                    @elseif($driverKey === 'microsoft-oauth')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8"/><rect x="13" y="3" width="8" height="8"/><rect x="3" y="13" width="8" height="8"/><rect x="13" y="13" width="8" height="8"/></svg>
                                    @elseif($driverKey === 'okta-oauth')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/></svg>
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
                                    <input type="hidden" name="category" value="sso">
                                    <input type="hidden" name="driver" value="{{ $driverKey }}">
                                    <div class="row mb-3">
                                        @foreach($driverInfo['config_fields'] as $field)
                                        <div class="col-md-{{ count($driverInfo['config_fields']) > 2 ? '4' : '6' }} mb-2">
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
                                    @if($driverKey === 'google-oauth')
                                    <div class="alert alert-info mb-3">
                                        <h4 class="alert-title">{{ __('Setup Instructions') }}</h4>
                                        <ol class="mb-0 small">
                                            <li>{{ __('Go to') }} <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener">Google Cloud Console</a></li>
                                            <li>{{ __('Create a new OAuth 2.0 Client ID (Web application)') }}</li>
                                            <li>{{ __('Add this as an Authorized redirect URI:') }} <code>{{ route('sso.callback', 'google-oauth') }}</code></li>
                                            <li>{{ __('Copy the Client ID and Client Secret here') }}</li>
                                        </ol>
                                    </div>
                                    @elseif($driverKey === 'microsoft-oauth')
                                    <div class="alert alert-info mb-3">
                                        <h4 class="alert-title">{{ __('Setup Instructions') }}</h4>
                                        <ol class="mb-0 small">
                                            <li>{{ __('Go to') }} <a href="https://portal.azure.com/#blade/Microsoft_AAD_RegisteredApps/ApplicationsListBlade" target="_blank" rel="noopener">Azure App Registrations</a></li>
                                            <li>{{ __('Register a new application (Web, Accounts in any org directory)') }}</li>
                                            <li>{{ __('Add this as a Redirect URI:') }} <code>{{ route('sso.callback', 'microsoft-oauth') }}</code></li>
                                            <li>{{ __('Create a Client Secret under Certificates & secrets') }}</li>
                                            <li>{{ __('Copy the Application (Client) ID, Client Secret, and Directory (Tenant) ID here') }}</li>
                                        </ol>
                                    </div>
                                    @elseif($driverKey === 'okta-oauth')
                                    <div class="alert alert-info mb-3">
                                        <h4 class="alert-title">{{ __('Setup Instructions') }}</h4>
                                        <ol class="mb-0 small">
                                            <li>{{ __('Log in to your') }} <a href="https://login.okta.com/" target="_blank" rel="noopener">Okta Admin Console</a></li>
                                            <li>{{ __('Go to Applications > Create App Integration > OIDC - OpenID Connect > Web Application') }}</li>
                                            <li>{{ __('Add this as a Sign-in redirect URI:') }} <code>{{ route('sso.callback', 'okta-oauth') }}</code></li>
                                            <li>{{ __('Copy the Client ID and Client Secret here') }}</li>
                                            <li>{{ __('Enter your Okta domain (e.g. https://your-org.okta.com)') }}</li>
                                        </ol>
                                    </div>
                                    @endif
                                    <button type="submit" class="btn btn-primary">
                                        {{ $existing ? __('Update Configuration') : __('Enable & Save') }}
                                    </button>
                                    @if($existing)
                                    <form action="{{ route('integrations.destroy', $existing) }}" method="POST" class="d-inline ms-2" onsubmit="return confirm('{{ __('Remove this SSO configuration?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">{{ __('Remove') }}</button>
                                    </form>
                                    @endif
                                </form>
                            </div>
                        </div>