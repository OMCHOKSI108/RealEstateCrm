<div class="card-body border-bottom py-3">
        <form method="GET" action="{{ route('properties.index') }}" class="crm-filter-capsule row g-2 align-items-center">
            <div class="col-md-3">
                <label for="property-search" class="visually-hidden">{{ __('Search address, city, zip') }}</label>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7"/><line x1="21" y1="21" x2="15" y2="15"/></svg>
                    </span>
                    <input type="search" id="property-search" name="search" class="form-control" placeholder="{{ __('Search address, city, zip...') }}" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label for="property-type-filter" class="visually-hidden">{{ __('Property type') }}</label>
                <select id="property-type-filter" name="property_type" class="form-select">
                    <option value="">{{ __('All Types') }}</option>
                    @foreach(\App\Services\CustomFieldService::getOptions('property_type') as $val => $label)
                        <option value="{{ $val }}" {{ request('property_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="property-condition-filter" class="visually-hidden">{{ __('Property condition') }}</label>
                <select id="property-condition-filter" name="condition" class="form-select">
                    <option value="">{{ __('All Conditions') }}</option>
                    @foreach(\App\Services\CustomFieldService::getOptions('property_condition') as $val => $label)
                        <option value="{{ $val }}" {{ request('condition') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if(($businessMode ?? 'wholesale') === 'wholesale')
            <div class="col-md-3">
                <label for="property-distress-filter" class="visually-hidden">{{ __('Distress markers') }}</label>
                <select id="property-distress-filter" name="distress[]" class="form-select" multiple size="1" title="{{ __('Distress Markers') }}">
                    @foreach(\App\Services\CustomFieldService::getOptions('distress_markers') as $val => $label)
                        <option value="{{ $val }}" {{ is_array(request('distress')) && in_array($val, request('distress')) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <small class="text-secondary d-block mt-1 ps-2">{{ __('Hold Ctrl to select multiple') }}</small>
            </div>
            @else
            <div class="col-md-2">
                <label for="property-listing-status-filter" class="visually-hidden">{{ __('Listing Status') }}</label>
                <select id="property-listing-status-filter" name="listing_status" class="form-select">
                    <option value="">{{ __('All Statuses') }}</option>
                    @foreach(['active' => __('Active'), 'pending' => __('Pending'), 'sold' => __('Sold'), 'withdrawn' => __('Withdrawn'), 'expired' => __('Expired')] as $val => $label)
                        <option value="{{ $val }}" {{ request('listing_status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-auto ms-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
                @if(request()->hasAny(['search', 'property_type', 'condition', 'distress', 'listing_status']))
                <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary">{{ __('Clear') }}</a>
                @endif
            </div>
        </form>
    </div>