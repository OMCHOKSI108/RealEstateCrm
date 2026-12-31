<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Edit Transaction') : __('Edit Deal') }}</h3>
            </div>
            <div class="card-body">
                <form id="deal-edit-form">
                    <div class="mb-2">
                        <label class="form-label">{{ __('Contract Price ($)') }}</label>
                        <input type="number" name="contract_price" class="form-control form-control-sm" step="0.01" value="{{ $deal->contract_price }}">
                    </div>
                    @if($businessMode === 'wholesale')
                    <div class="mb-2">
                        <label class="form-label">{{ __('Assignment Fee ($)') }}</label>
                        <input type="number" name="assignment_fee" class="form-control form-control-sm" step="0.01" value="{{ $deal->assignment_fee }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Earnest Money ($)') }}</label>
                        <input type="number" name="earnest_money" class="form-control form-control-sm" step="0.01" value="{{ $deal->earnest_money }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Inspection Period (days)') }}</label>
                        <input type="number" name="inspection_period_days" class="form-control form-control-sm" min="0" value="{{ $deal->inspection_period_days }}">
                    </div>
                    @else
                    <div class="mb-2">
                        <label class="form-label">{{ __('Listing Commission (%)') }}</label>
                        <input type="number" name="listing_commission_pct" class="form-control form-control-sm" step="0.01" min="0" max="100" value="{{ $deal->listing_commission_pct }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Buyer Commission (%)') }}</label>
                        <input type="number" name="buyer_commission_pct" class="form-control form-control-sm" step="0.01" min="0" max="100" value="{{ $deal->buyer_commission_pct }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Total Commission ($)') }}</label>
                        <input type="number" name="total_commission" class="form-control form-control-sm" step="0.01" value="{{ $deal->total_commission }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('MLS #') }}</label>
                        <input type="text" name="mls_number" class="form-control form-control-sm" maxlength="30" value="{{ $deal->mls_number }}">
                    </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label">{{ __('Contract Date') }}</label>
                        <input type="date" name="contract_date" class="form-control form-control-sm" value="{{ $deal->contract_date ? $deal->contract_date->format('Y-m-d') : '' }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Closing Date') }}</label>
                        <input type="date" name="closing_date" class="form-control form-control-sm" value="{{ $deal->closing_date ? $deal->closing_date->format('Y-m-d') : '' }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="3">{{ $deal->notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-sm">{{ __('Save Changes') }}</button>
                </form>
            </div>
        </div>