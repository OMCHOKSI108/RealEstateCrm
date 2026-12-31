<form action="{{ route('leads.property.store', $lead) }}" method="POST" id="property-form">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label required">{{ __('Address') }}</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $lead->property->address ?? '') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label required">{{ __('City') }}</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $lead->property->city ?? '') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label required">{{ Fmt::stateLabel() }}</label>
                    <input type="text" name="state" class="form-control" maxlength="{{ Fmt::stateMaxLength() }}" value="{{ old('state', $lead->property->state ?? '') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label required">{{ Fmt::postalCodeLabel() }}</label>
                    <input type="text" name="zip_code" class="form-control" maxlength="{{ Fmt::postalCodeMaxLength() }}" value="{{ old('zip_code', $lead->property->zip_code ?? '') }}" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label required">{{ __('Property Type') }}</label>
                    <select name="property_type" class="form-select" required>
                        @foreach(\App\Services\CustomFieldService::getOptions('property_type') as $val => $label)
                            <option value="{{ $val }}" {{ old('property_type', $lead->property->property_type ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Condition') }}</label>
                    <select name="condition" class="form-select">
                        <option value="">{{ __('Select...') }}</option>
                        @foreach(\App\Services\CustomFieldService::getOptions('property_condition') as $val => $label)
                            <option value="{{ $val }}" {{ old('condition', $lead->property->condition ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Bedrooms') }}</label>
                    <input type="number" name="bedrooms" class="form-control" min="0" value="{{ old('bedrooms', $lead->property->bedrooms ?? '') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Bathrooms') }}</label>
                    <input type="number" name="bathrooms" class="form-control" min="0" step="0.5" value="{{ old('bathrooms', $lead->property->bathrooms ?? '') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('Year Built') }}</label>
                    <input type="number" name="year_built" class="form-control" min="1800" max="{{ date('Y') }}" value="{{ old('year_built', $lead->property->year_built ?? '') }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ Fmt::areaLabel() }}</label>
                    <input type="number" name="square_footage" class="form-control" min="0" value="{{ old('square_footage', $lead->property->square_footage ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ Fmt::lotSizeLabel() }}</label>
                    <input type="number" name="lot_size" class="form-control" step="0.01" min="0" value="{{ old('lot_size', $lead->property->lot_size ?? '') }}">
                </div>
                @if(($businessMode ?? 'wholesale') === 'wholesale')
                <div class="col-md-4">
                    <label class="form-label">{{ __('Distress Markers') }}</label>
                    @php $currentMarkers = old('distress_markers', $lead->property->distress_markers ?? []); @endphp
                    <select name="distress_markers[]" class="form-select" multiple size="5">
                        @foreach(\App\Services\CustomFieldService::getOptions('distress_markers') as $val => $label)
                            <option value="{{ $val }}" {{ is_array($currentMarkers) && in_array($val, $currentMarkers) ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <small class="text-secondary">{{ __('Hold Ctrl/Cmd to select multiple') }}</small>
                </div>
                @endif
            </div>
            @if(($businessMode ?? 'wholesale') === 'wholesale')
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('Estimated Value') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="estimated_value" class="form-control" step="0.01" min="0" value="{{ old('estimated_value', $lead->property->estimated_value ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('After Repair Value') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="after_repair_value" id="after_repair_value" class="form-control calc-field" step="0.01" min="0" value="{{ old('after_repair_value', $lead->property->after_repair_value ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Repair Estimate') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="repair_estimate" id="repair_estimate" class="form-control calc-field" step="0.01" min="0" value="{{ old('repair_estimate', $lead->property->repair_estimate ?? '') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('MAO') }}</label>
                    <div class="form-control-plaintext">
                        <strong id="mao-display" class="h4">$0.00</strong>
                        <br><small class="text-secondary">{{ __('(ARV x 70%) - Repairs') }}</small>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('Asking Price') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="asking_price" class="form-control" step="0.01" min="0" value="{{ old('asking_price', $lead->property->asking_price ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Our Offer') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="our_offer" id="our_offer" class="form-control calc-field" step="0.01" min="0" value="{{ old('our_offer', $lead->property->our_offer ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Assignment Fee') }}</label>
                    <div class="form-control-plaintext">
                        <strong id="assignment-fee" class="h4">$0.00</strong>
                    </div>
                </div>
            </div>
            @else
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('List Price') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="list_price" class="form-control" step="0.01" min="0" value="{{ old('list_price', $lead->property->list_price ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Listing Status') }}</label>
                    <select name="listing_status" class="form-select">
                        <option value="">{{ __('Select...') }}</option>
                        @foreach(['active' => __('Active'), 'pending' => __('Pending'), 'sold' => __('Sold'), 'withdrawn' => __('Withdrawn'), 'expired' => __('Expired')] as $val => $label)
                            <option value="{{ $val }}" {{ old('listing_status', $lead->property->listing_status ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('Asking Price') }} ({{ Fmt::currencySymbol() }})</label>
                    <input type="number" name="asking_price" class="form-control" step="0.01" min="0" value="{{ old('asking_price', $lead->property->asking_price ?? '') }}">
                </div>
            </div>
            @endif
            <div class="mb-3">
                <label class="form-label">{{ __('Notes') }}</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $lead->property->notes ?? '') }}</textarea>
            </div>
            <div class="text-end">
                <button type="submit" class="btn btn-primary">{{ __('Save Property') }}</button>
            </div>
        </form>