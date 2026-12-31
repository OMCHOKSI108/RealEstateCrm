<div class="card">
    <div class="card-header"><h2 class="card-title">{{ __('Company profile') }}</h2></div>
    <form method="POST" action="{{ route('onboarding.company') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <label for="company-logo" class="form-label">{{ __('Company logo') }}</label>
                    <div class="crm-logo-preview mb-3">
                        <img id="company-logo-preview" @if($tenant->logo_path) src="{{ asset('storage/' . $tenant->logo_path) }}" @else hidden @endif alt="{{ __('Company logo preview') }}">
                        <span id="company-logo-placeholder" class="text-secondary small" @if($tenant->logo_path) hidden @endif>{{ __('Your logo') }}</span>
                    </div>
                    <input type="file" id="company-logo" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" aria-describedby="logo-help">
                    <div id="logo-help" class="form-hint">{{ __('Optional. PNG, JPG, or WebP, up to 2 MB.') }}</div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="admin-name" class="form-label">{{ __('Your name') }}</label>
                        <input type="text" id="admin-name" name="admin_name" class="form-control @error('admin_name') is-invalid @enderror" value="{{ old('admin_name', in_array($user->name, ['Marcus Johnson', 'Amanda Brooks'], true) ? '' : $user->name) }}" placeholder="{{ __('Enter your full name') }}" autocomplete="name" maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="company-name" class="form-label required">{{ __('Company name') }}</label>
                        <input type="text" id="company-name" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $hasCompanyProfile ? $tenant->branding_name : ($isDemoWorkspace ? '' : $tenant->branding_name)) }}" placeholder="{{ __('Enter your company name') }}" autocomplete="organization" maxlength="255" required autofocus>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-7">
                            <label for="company-timezone" class="form-label required">{{ __('Timezone') }}</label>
                            <x-timezone-picker id="company-timezone" :value="$tenant->timezone ?? 'UTC'" :required="true" />
                        </div>
                        <div class="col-sm-5">
                            <label for="company-currency" class="form-label required">{{ __('Currency') }}</label>
                            <select id="company-currency" name="currency" class="form-select" required>
                                @foreach(['USD', 'INR', 'EUR', 'GBP', 'CAD', 'AUD'] as $currency)
                                    <option value="{{ $currency }}" @selected(old('currency', $tenant->currency ?? 'USD') === $currency)>{{ $currency }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <p class="text-secondary small mt-3 mb-0">{{ __('You can update your company branding and preferences later in Settings.') }}</p>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex flex-wrap justify-content-between gap-2">
            <div>
                @if(! $user->needsWorkspaceSetup())
                    <a href="{{ route('settings.index', ['tab' => 'general']) }}" class="btn btn-outline-secondary">← {{ __('Back') }}</a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Save and continue') }}</button>
        </div>
    </form>
</div>
@push('scripts')
<script>
(function () {
    const input = document.getElementById('company-logo');
    const preview = document.getElementById('company-logo-preview');
    const placeholder = document.getElementById('company-logo-placeholder');
    const originalSrc = preview.getAttribute('src');
    let previewUrl;
    input.addEventListener('change', function () {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        const file = this.files[0];
        if (file && ['image/png', 'image/jpeg', 'image/webp'].includes(file.type) && file.size <= 2 * 1024 * 1024) {
            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.hidden = false;
            placeholder.hidden = true;
        } else {
            if (originalSrc) preview.src = originalSrc;
            else preview.removeAttribute('src');
            preview.hidden = !originalSrc;
            placeholder.hidden = !!originalSrc;
        }
    });
    window.addEventListener('pagehide', function () { if (previewUrl) URL.revokeObjectURL(previewUrl); });
})();
</script>
@endpush
