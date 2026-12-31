<div class="card mb-3" id="add-comp-card">
    <div class="card-header">
        <h3 class="card-title" id="comp-form-title">{{ __('Add Comparable Sale') }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ url('/properties/' . $property->id . '/comps') }}" method="POST" id="comp-form">
            @csrf
            <input type="hidden" name="_method" value="POST" id="comp-method">

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Address') }}</label>
                    <input type="text" name="address" class="form-control" required id="comp-address">
                </div>
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Sale Price') }}</label>
                    <input type="number" name="sale_price" class="form-control" step="0.01" min="0" required id="comp-sale-price">
                </div>
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Sale Date') }}</label>
                    <input type="date" name="sale_date" class="form-control" required id="comp-sale-date">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <label class="form-label">{{ __('Sqft') }}</label>
                    <input type="number" name="sqft" class="form-control" min="0" id="comp-sqft">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Beds') }}</label>
                    <input type="number" name="beds" class="form-control" min="0" id="comp-beds">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Baths') }}</label>
                    <input type="number" name="baths" class="form-control" min="0" step="0.5" id="comp-baths">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Year Built') }}</label>
                    <input type="number" name="year_built" class="form-control" min="1800" max="{{ date('Y') + 1 }}" id="comp-year-built">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Distance (mi)') }}</label>
                    <input type="number" name="distance_miles" class="form-control" step="0.01" min="0" id="comp-distance">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Condition') }}</label>
                    <select name="condition" class="form-select" id="comp-condition">
                        <option value="">-</option>
                        <option value="excellent">{{ __('Excellent') }}</option>
                        <option value="good">{{ __('Good') }}</option>
                        <option value="average">{{ __('Average') }}</option>
                        <option value="fair">{{ __('Fair') }}</option>
                        <option value="poor">{{ __('Poor') }}</option>
                    </select>
                </div>
            </div>

            {{-- Adjustments Section --}}
            <div class="mb-3">
                <label class="form-label">{{ __('Adjustments') }}</label>
                <div id="adjustments-container">
                    {{-- Dynamic rows added by JS --}}
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-adjustment-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    {{ __('Add Adjustment') }}
                </button>
            </div>

            {{-- Calculated Adjusted Price --}}
            <div class="mb-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-secondary">{{ __('Adjusted Price:') }}</span>
                    <span class="fw-bold fs-3" id="calculated-adjusted-price">{{ Fmt::currency(0) }}</span>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('Notes') }}</label>
                <input type="text" name="notes" class="form-control" id="comp-notes" placeholder="{{ __('Optional notes about this comp') }}">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="comp-submit-btn">{{ __('Add Comparable') }}</button>
                <button type="button" class="btn btn-ghost-secondary" id="comp-cancel-btn" style="display:none;">{{ __('Cancel Edit') }}</button>
            </div>
        </form>
    </div>
</div>