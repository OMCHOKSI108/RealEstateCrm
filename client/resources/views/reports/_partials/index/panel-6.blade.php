<div class="card mb-3" aria-label="{{ __('Conversion funnel chart showing lead progression through stages') }}">
    <div class="card-header">
        <h3 class="card-title">{{ __('Conversion Funnel') }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.exportFunnel', ['from' => $from, 'to' => $to]) }}" class="btn btn-outline-secondary btn-sm">{{ __('Export CSV') }}</a>
        </div>
    </div>
    <div class="card-body">
        @php
            $funnelLabels = ['new' => __('New Leads'), 'contacted' => __('Contacted'), 'negotiating' => __('Negotiating'), 'offer_made' => __('Offer Made'), 'under_contract' => __('Under Contract'), 'closed_won' => __('Closed Won')];
            $maxFunnel = max(array_values($funnel)) ?: 1;
        @endphp
        @foreach($funnel as $stage => $count)
        <div class="mb-2">
            <div class="d-flex justify-content-between mb-1">
                <span>{{ $funnelLabels[$stage] ?? __(ucwords(str_replace('_', ' ', $stage))) }}</span>
                <span class="text-secondary">{{ $count }}</span>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="{{ round(($count / $maxFunnel) * 100) }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ ($funnelLabels[$stage] ?? __(ucwords(str_replace('_', ' ', $stage)))) . ': ' . $count }}" style="height: 20px;">
                <div class="progress-bar bg-primary" style="width: {{ round(($count / $maxFunnel) * 100) }}%">{{ $count }}</div>
            </div>
        </div>
        @endforeach
    </div>
    <noscript>
        <div class="card-body">
            <p>{{ __('See the data tables below for detailed numbers.') }}</p>
        </div>
    </noscript>
    <div class="visually-hidden" aria-label="{{ __('Chart data summary') }}">
        <p>{{ __('See the data tables below for detailed numbers.') }}</p>
    </div>
</div>