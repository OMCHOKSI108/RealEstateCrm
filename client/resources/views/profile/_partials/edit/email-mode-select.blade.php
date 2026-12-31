<form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Profile Info -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Profile Information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Name') }}</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('Email') }}</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Role') }}</label>
                            <input type="text" class="form-control" value="{{ __(ucwords(str_replace('_', ' ', $user->role->name))) }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Member Since') }}</label>
                            <input type="text" class="form-control" value="{{ $user->created_at->format('M d, Y') }}" disabled>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Change Password') }}</h3>
                </div>
                <div class="card-body">
                    <p class="text-secondary small mb-3">{{ __('Leave blank to keep your current password.') }}</p>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Current Password') }}</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('New Password') }}</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Confirm Password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Identity -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Outgoing Email Identity') }}</h3>
                </div>
                <div class="card-body">
                    <p class="text-secondary small mb-3">{{ __('Control how your outgoing emails appear to leads. Choose between the shared company mailbox or your personal identity.') }}</p>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Email Mode') }}</label>
                            <select name="email_mode" class="form-select" id="email-mode-select">
                                <option value="shared" {{ old('email_mode', $user->email_mode) === 'shared' ? 'selected' : '' }}>{{ __('Shared Mailbox (company default)') }}</option>
                                <option value="personal" {{ old('email_mode', $user->email_mode) === 'personal' ? 'selected' : '' }}>{{ __('Personal Identity') }}</option>
                            </select>
                            <small class="form-hint">{{ __('Shared uses the system From address. Personal uses your details below.') }}</small>
                        </div>
                    </div>
                    <div id="personal-email-fields" style="{{ old('email_mode', $user->email_mode) === 'personal' ? '' : 'display:none;' }}">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('From Name') }}</label>
                                <input type="text" name="email_from_name" class="form-control @error('email_from_name') is-invalid @enderror" value="{{ old('email_from_name', $user->email_from_name) }}" placeholder="{{ $user->name }}">
                                @error('email_from_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">{{ __('The name leads will see. Defaults to your profile name.') }}</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Reply-To Address') }}</label>
                                <input type="email" name="email_reply_to" class="form-control @error('email_reply_to') is-invalid @enderror" value="{{ old('email_reply_to', $user->email_reply_to) }}" placeholder="{{ $user->email }}">
                                @error('email_reply_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-hint">{{ __('When leads reply, their response goes to this address. Defaults to your login email.') }}</small>
                            </div>
                        </div>
                        <div class="alert alert-info py-2">
                            <small>{{ __('Emails are still sent through the system SMTP server configured in Settings > Email. Your personal identity only changes the From name and Reply-To header.') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notification Delivery -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Notification Delivery') }}</h3>
                </div>
                <div class="card-body">
                    <p class="text-secondary small mb-3">{{ __('Choose how you receive notifications.') }}</p>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-check mb-2">
                                <input type="radio" name="notification_delivery" value="instant" class="form-check-input" {{ old('notification_delivery', $user->notification_delivery ?? 'instant') === 'instant' ? 'checked' : '' }}>
                                <span class="form-check-label">
                                    <strong>{{ __('Instant') }}</strong>
                                    <span class="d-block text-secondary small">{{ __('Receive email notifications immediately') }}</span>
                                </span>
                            </label>
                            <label class="form-check">
                                <input type="radio" name="notification_delivery" value="daily_digest" class="form-check-input" {{ old('notification_delivery', $user->notification_delivery ?? 'instant') === 'daily_digest' ? 'checked' : '' }}>
                                <span class="form-check-label">
                                    <strong>{{ __('Daily Digest') }}</strong>
                                    <span class="d-block text-secondary small">{{ __('Receive a summary email once per day at 7:00 AM') }}</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
            </div>
        </form>