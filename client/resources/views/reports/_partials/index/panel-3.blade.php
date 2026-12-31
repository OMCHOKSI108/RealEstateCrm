<div class="card mb-3" aria-label="{{ __('List stacking effectiveness chart showing property list overlap') }}">
    <div class="card-header">
        <h3 class="card-title">{{ __('List Stacking Effectiveness') }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.exportListStacking') }}" class="btn btn-outline-secondary btn-sm">{{ __('Export CSV') }}</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row text-center mb-3">
            <div class="col-md-4">
                <div class="subheader">{{ __('1 List') }}</div>
                <div class="h2">{{ $stackDepth['1_list'] }}</div>
            </div>
            <div class="col-md-4">
                <div class="subheader">{{ __('2 Lists') }}</div>
                <div class="h2 text-warning">{{ $stackDepth['2_lists'] }}</div>
            </div>
            <div class="col-md-4">
                <div class="subheader">{{ __('3+ Lists') }}</div>
                <div class="h2 text-success">{{ $stackDepth['3_plus'] }}</div>
            </div>
        </div>
        @php
            $maxStack = max($stackDepth['1_list'], $stackDepth['2_lists'], $stackDepth['3_plus']) ?: 1;
        @endphp
        <div class="mb-2">
            <div class="d-flex justify-content-between mb-1">
                <span>{{ __('1 List') }}</span>
                <span>{{ $stackDepth['1_list'] }}</span>
            </div>
            <div class="progress" style="height: 20px;">
                <div class="progress-bar bg-azure" style="width: {{ round(($stackDepth['1_list'] / $maxStack) * 100) }}%"></div>
            </div>
        </div>
        <div class="mb-2">
            <div class="d-flex justify-content-between mb-1">
                <span>{{ __('2 Lists') }}</span>
                <span>{{ $stackDepth['2_lists'] }}</span>
            </div>
            <div class="progress" style="height: 20px;">
                <div class="progress-bar bg-yellow" style="width: {{ round(($stackDepth['2_lists'] / $maxStack) * 100) }}%"></div>
            </div>
        </div>
        <div class="mb-2">
            <div class="d-flex justify-content-between mb-1">
                <span>{{ __('3+ Lists (High Motivation)') }}</span>
                <span>{{ $stackDepth['3_plus'] }}</span>
            </div>
            <div class="progress" style="height: 20px;">
                <div class="progress-bar bg-green" style="width: {{ round(($stackDepth['3_plus'] / $maxStack) * 100) }}%"></div>
            </div>
        </div>
    </div>
    <div class="visually-hidden" aria-label="{{ __('Chart data summary') }}">
        <p>{{ __('See the data tables below for detailed numbers.') }}</p>
    </div>
</div>