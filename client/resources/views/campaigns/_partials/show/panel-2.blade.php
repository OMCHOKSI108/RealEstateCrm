<div class="row mb-3">
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ __('Total Leads') }}</div>
                <div class="h1 mb-0">{{ number_format($leadCount) }}</div>
                @if($campaign->target_count > 0)
                    <div class="mt-1">
                        @php $pct = min(round(($leadCount / $campaign->target_count) * 100), 100); @endphp
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary" style="width: {{ $pct }}%" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="text-secondary">{{ $pct }}% {{ __('of target') }}</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Created') }}</div>
                <div class="h1 mb-0">{{ number_format($dealCount) }}</div>
                @if($leadCount > 0)
                    <small class="text-secondary">{{ round(($dealCount / $leadCount) * 100, 1) }}% {{ __('conversion') }}</small>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ __('Closed Won') }}</div>
                <div class="h1 mb-0 text-green">{{ number_format($closedDealCount) }}</div>
                @if($dealCount > 0)
                    <small class="text-secondary">{{ round(($closedDealCount / $dealCount) * 100, 1) }}% {{ __('close rate') }}</small>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ __('Total Revenue') }}</div>
                <div class="h1 mb-0 text-green">{{ \Fmt::currency($revenue) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ __('ROI') }}</div>
                @if($roi !== null)
                    <div class="h1 mb-0 {{ $roi >= 0 ? 'text-green' : 'text-red' }}">{{ $roi }}%</div>
                    <small class="text-secondary">{{ \Fmt::currency($spend) }} {{ __('spent') }}</small>
                @else
                    <div class="h1 mb-0 text-secondary">{{ __('N/A') }}</div>
                    <small class="text-secondary">{{ __('No spend recorded') }}</small>
                @endif
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="card">
            <div class="card-body text-center py-3">
                <div class="subheader text-secondary mb-1">{{ __('Cost Per Lead') }}</div>
                @if($costPerLead !== null)
                    <div class="h1 mb-0">{{ \Fmt::currency($costPerLead) }}</div>
                @else
                    <div class="h1 mb-0 text-secondary">{{ __('N/A') }}</div>
                    <small class="text-secondary">{{ __('No data yet') }}</small>
                @endif
            </div>
        </div>
    </div>
</div>