<section class="bp-register" id="register">
            <span class="editorial-kicker mb-3">{{ __('Your next chapter') }}</span>
            <h2 class="section-heading">{{ $isRE ? __('Register as a Client') : __('Register as a Buyer') }}</h2>
            <p class="text-muted mb-4">{{ $isRE ? __('Sign up to receive notifications about new listings that match your criteria.') : __('Sign up to receive notifications about new investment properties that match your criteria.') }}</p>

            <div class="register-section">
                <form action="{{ route('buyer-portal.register', $tenant->slug) }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="portal-first_name" class="form-label">{{ __('First Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" id="portal-first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="portal-last_name" class="form-label">{{ __('Last Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="portal-last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="portal-email" class="form-label">{{ __('Email Address') }} <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="portal-email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="portal-phone" class="form-label">{{ __('Phone') }}</label>
                            <input type="tel" name="phone" id="portal-phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="portal-company" class="form-label">{{ __('Company') }}</label>
                            <input type="text" name="company" id="portal-company" class="form-control @error('company') is-invalid @enderror" value="{{ old('company') }}">
                            @error('company')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="portal-max-price" class="form-label">{{ __('Max Purchase Price') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ $tenant->currency ?? 'USD' }}</span>
                                <input type="number" name="max_purchase_price" id="portal-max-price" class="form-control @error('max_purchase_price') is-invalid @enderror" value="{{ old('max_purchase_price') }}" min="0" step="1000">
                            </div>
                            @error('max_purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('Preferred Property Types') }}</label>
                            <div class="row">
                                @php
                                    $propertyTypes = [
                                        'single_family'  => __('Single Family'),
                                        'multi_family'   => __('Multi-Family'),
                                        'condo'          => __('Condo'),
                                        'townhouse'      => __('Townhouse'),
                                        'land'           => __('Land'),
                                        'commercial'     => __('Commercial'),
                                    ];
                                    $oldTypes = old('preferred_property_types', []);
                                @endphp
                                @foreach($propertyTypes as $val => $label)
                                    <div class="col-6 col-md-4 col-lg-2">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="preferred_property_types[]" value="{{ $val }}" id="type-{{ $val }}" {{ in_array($val, $oldTypes) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="type-{{ $val }}">{{ $label }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="portal-preferred_zip_codes" class="form-label">{{ __('Preferred Zip Codes') }}</label>
                            <textarea name="preferred_zip_codes" id="portal-preferred_zip_codes" class="form-control @error('preferred_zip_codes') is-invalid @enderror" rows="2" placeholder="{{ __('Enter zip codes separated by commas (e.g., 33101, 33109, 33131)') }}">{{ old('preferred_zip_codes') }}</textarea>
                            @error('preferred_zip_codes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label for="portal-notes" class="form-label">{{ __('Notes') }}</label>
                            <textarea name="notes" id="portal-notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="{{ __('Any additional criteria or information...') }}">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>