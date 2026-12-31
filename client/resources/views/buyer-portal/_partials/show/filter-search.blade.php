<div class="filter-bar">
                <div class="row g-2 align-items-end">
                    <div class="col-md-6 col-lg-3">
                        <label for="filter-search" class="form-label small fw-semibold mb-1">{{ __('Search') }}</label>
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="10" cy="10" r="7"/><line x1="21" y1="21" x2="15" y2="15"/></svg>
                            </span>
                            <input type="search" class="form-control form-control-sm" id="filter-search" placeholder="{{ __('Address, city, zip...') }}" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <label for="filter-type" class="form-label small fw-semibold mb-1">{{ __('Property Type') }}</label>
                        <select class="form-select form-select-sm" id="filter-type">
                            <option value="">{{ __('All Types') }}</option>
                            @php
                                $types = $properties->pluck('property_type')->unique()->filter()->sort();
                            @endphp
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ __(ucwords(str_replace('_', ' ', $type))) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="filter-city" class="form-label small fw-semibold mb-1">{{ __('City') }}</label>
                        <select class="form-select form-select-sm" id="filter-city">
                            <option value="">{{ __('All Cities') }}</option>
                            @php
                                $cities = $properties->pluck('city')->unique()->filter()->sort();
                            @endphp
                            @foreach($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="filter-beds" class="form-label small fw-semibold mb-1">{{ __('Bedrooms') }}</label>
                        <select class="form-select form-select-sm" id="filter-beds">
                            <option value="">{{ __('Any') }}</option>
                            <option value="1">1+</option>
                            <option value="2">2+</option>
                            <option value="3">3+</option>
                            <option value="4">4+</option>
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="filter-reset">{{ __('Reset Filters') }}</button>
                    </div>
                </div>
            </div>