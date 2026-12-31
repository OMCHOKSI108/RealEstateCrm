<form action="{{ route('settings.updateGeneral') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Company Name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $tenant->branding_name) }}" maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Company Logo') }}</label>
                            @if($tenant->logo_path)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $tenant->logo_path) }}" alt="Company Logo" style="max-height: 60px; max-width: 200px;" class="rounded">
                                </div>
                            @endif
                            <input type="file" name="logo" class="form-control" accept="image/png">
                            <small class="form-hint">{{ __('PNG. Max 2 MB.') }}</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label" for="theme_color">{{ __('Theme Color') }}</label>
                            <input id="theme_color" type="text" name="theme_color" class="form-control @error('theme_color') is-invalid @enderror"
                                   value="{{ old('theme_color', $tenant->theme_color) }}" placeholder="#1E3A5F" maxlength="7" pattern="#[0-9a-fA-F]{6}">
                            <small class="form-hint">{{ __('Enter a hex color or leave blank to use the default theme.') }}</small>
                            @error('theme_color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Country') }}</label>
                            <select name="country" class="form-select">
                                @foreach(\Fmt::countries() as $code => $name)
                                    <option value="{{ $code }}" {{ ($tenant->country ?? 'US') === $code ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="settings-timezone" class="form-label">{{ __('Timezone') }}</label>
                            <x-timezone-picker id="settings-timezone" :value="$tenant->timezone ?? 'America/New_York'" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Measurement System') }}</label>
                            <select name="measurement_system" class="form-select">
                                <option value="imperial" {{ ($tenant->measurement_system ?? 'imperial') === 'imperial' ? 'selected' : '' }}>{{ __('Imperial (sq ft, acres)') }}</option>
                                <option value="metric" {{ ($tenant->measurement_system ?? 'imperial') === 'metric' ? 'selected' : '' }}>{{ __('Metric') }} (m&sup2;, hectares)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Currency') }}</label>
                            <select name="currency" class="form-select">
                                @foreach(\Fmt::currencies() as $code => $label)
                                    <option value="{{ $code }}" {{ ($tenant->currency ?? 'USD') === $code ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Date Format') }}</label>
                            <select name="date_format" class="form-select">
                                @foreach(['m/d/Y' => 'MM/DD/YYYY', 'd/m/Y' => 'DD/MM/YYYY', 'Y-m-d' => 'YYYY-MM-DD', 'd.m.Y' => 'DD.MM.YYYY', 'j M Y' => 'D Mon YYYY'] as $fmt => $label)
                                    <option value="{{ $fmt }}" {{ ($tenant->date_format ?? 'm/d/Y') === $fmt ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('Language') }}</label>
                            @php
                                $availableLocales = ['en' => 'English'];
                                foreach (glob(lang_path('*.json')) as $langFile) {
                                    $code = basename($langFile, '.json');
                                    $names = [
                                        'nl' => 'Nederlands (Dutch)',
                                        'de' => 'Deutsch (German)',
                                        'fr' => "Fran\xC3\xA7ais (French)",
                                        'es' => "Espa\xC3\xB1ol (Spanish)",
                                        'pt' => "Portugu\xC3\xAAs (Portuguese)",
                                        'it' => 'Italiano (Italian)',
                                    ];
                                    $availableLocales[$code] = $names[$code] ?? strtoupper($code);
                                }
                            @endphp
                            <select name="locale" class="form-select">
                                @foreach($availableLocales as $code => $name)
                                    <option value="{{ $code }}" {{ ($tenant->locale ?? 'en') === $code ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            <small class="form-hint">{{ __('Drop language JSON files into') }} <code>lang/</code> {{ __('to add more languages') }}</small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
                </form>