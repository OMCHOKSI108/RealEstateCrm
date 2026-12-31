<div class="card mb-3 mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Two-Factor Authentication') }}</h3>
            </div>
            <div class="card-body">
                @if($user->two_factor_enabled)
                    <div class="alert alert-success mb-3">
                        <strong>{{ __('2FA is enabled.') }}</strong> {{ __('Your account is protected with two-factor authentication.') }}
                    </div>
                    @if($user->tenant && $user->tenant->require_2fa)
                        <div class="alert alert-info mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-lock" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="11" width="14" height="10" rx="2" /><circle cx="12" cy="16" r="1" /><path d="M8 11v-4a4 4 0 0 1 8 0v4" /></svg>
                            {{ __('Your organization requires 2FA. It cannot be disabled.') }}
                        </div>
                    @else
                        <form action="{{ route('two-factor.disable') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="mb-3">
                                <label class="form-label">{{ __('Confirm your password to disable 2FA') }}</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required style="max-width:300px;">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-outline-danger">{{ __('Disable 2FA') }}</button>
                        </form>
                    @endif
                @else
                    @if($user->tenant && $user->tenant->require_2fa)
                        <div class="alert alert-warning mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-triangle" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
                            <strong>{{ __('2FA Required') }}</strong> — {{ __('Your organization requires two-factor authentication. Please set it up to continue using the CRM.') }}
                        </div>
                    @else
                        <p class="text-secondary mb-3">{{ __('Add an extra layer of security to your account using a TOTP authenticator app.') }}</p>
                    @endif
                    <a href="{{ route('two-factor.setup') }}" class="btn btn-primary">{{ __('Enable 2FA') }}</a>
                @endif
            </div>
        </div>