<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Team Performance Leaderboard') }}</h3>
        <div class="card-actions">
            <a href="{{ route('reports.exportTeamPerformance', ['from' => $from, 'to' => $to]) }}" class="btn btn-outline-secondary btn-sm">{{ __('Export CSV') }}</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>{{ __('Agent') }}</th><th>{{ __('Leads Contacted') }}</th><th>{{ __('Offers Made') }}</th><th>{{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Closed') }}</th><th>{{ $modeTerms['money_label'] ?? __('Fees') }} {{ __('Generated') }}</th></tr>
            </thead>
            <tbody>
                @foreach($teamPerformance as $row)
                <tr>
                    <td>{{ $row->agent->name }}</td>
                    <td>{{ $row->leadsContacted }}</td>
                    <td>{{ $row->offersMade }}</td>
                    <td>{{ $row->dealsClosed }}</td>
                    <td>{{ Fmt::currency($row->feesGenerated) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>