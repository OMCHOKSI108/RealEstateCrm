<div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Two-Factor Authentication Providers') }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-3">{{ __('The built-in TOTP authenticator app is always available as the default. Install plugins to add additional 2FA providers (e.g., Duo, Authy, SMS-based).') }}</p>
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>{{ __('Provider') }}</th>
                                        <th>{{ __('Type') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <strong>{{ __('Authenticator App (TOTP)') }}</strong>
                                            <div class="text-secondary small">{{ __('Google Authenticator, Authy, 1Password, etc.') }}</div>
                                        </td>
                                        <td><span class="badge bg-blue-lt">{{ __('Built-in') }}</span></td>
                                        <td><span class="badge bg-green-lt">{{ __('Always Active') }}</span></td>
                                        <td><span class="text-secondary">{{ __('Default provider') }}</span></td>
                                    </tr>
                                    @php
                                        $twoFaIntegrations = \App\Models\Integration::withoutGlobalScopes()
                                            ->where('tenant_id', $tenant->id)
                                            ->where('category', '2fa')
                                            ->get();
                                    @endphp
                                    @foreach($twoFaIntegrations as $integration)
                                    <tr>
                                        <td><strong>{{ $integration->name }}</strong></td>
                                        <td><span class="badge bg-purple-lt">{{ __('Custom') }}</span></td>
                                        <td>
                                            @if($integration->is_active)
                                                <span class="badge bg-green-lt">{{ __('Active') }}</span>
                                            @else
                                                <span class="badge bg-secondary-lt">{{ __('Inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('integrations.toggle', $integration) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $integration->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                    {{ $integration->is_active ? __('Disable') : __('Enable') }}
                                                </button>
                                            </form>
                                            <form action="{{ route('integrations.destroy', $integration) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Remove this integration?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('Remove') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>