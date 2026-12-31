<div class="row mb-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="subheader">{{ __('Conversion Rate') }}</div>
                <div class="h1 mb-0">{{ $conversionRate }}%</div>
                <div class="text-secondary">{{ $closedDeals }} {{ __('closed') }} / {{ $totalLeads }} {{ __('leads') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="subheader">{{ __('Total Leads') }}</div>
                <div class="h1 mb-0">{{ $totalLeads }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="subheader">{{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Closed') }}</div>
                <div class="h1 mb-0">{{ $closedDeals }}</div>
            </div>
        </div>
    </div>
</div>