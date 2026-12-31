<div class="row row-deck row-cards mb-4" data-widget-section="charts-row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header border-0">
                <h3 class="card-title">{{ __('Leads vs Closed') }} {{ $modeTerms['deal_label'] ?? __('Deals') }}s</h3>
                <div class="card-actions">
                    <span class="text-secondary small">{{ __('Last 6 months') }}</span>
                </div>
            </div>
            <div class="card-body pt-0">
                <div id="chart-monthly" style="height: 260px;" role="img" aria-label="{{ __('Bar chart showing new leads versus closed deals over the last 6 months') }}"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header border-0">
                <h3 class="card-title">{{ __('Lead Sources') }}</h3>
            </div>
            <div class="card-body pt-0 d-flex align-items-center justify-content-center">
                <div style="width: 100%; max-width: 260px;">
                    <div id="chart-sources" style="height: 260px;" role="img" aria-label="{{ __('Donut chart showing lead distribution by source') }}"></div>
                </div>
            </div>
        </div>
    </div>
</div>