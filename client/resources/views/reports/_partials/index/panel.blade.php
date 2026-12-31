<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Conversion Trend (Monthly)') }}</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>{{ __('Month') }}</th>
                    <th>{{ __('Leads') }}</th>
                    <th>{{ __('Closed') }}</th>
                    <th>{{ __('Conversion Rate') }}</th>
                    <th>{{ __('Trend') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($conversionTrend as $trend)
                <tr>
                    <td>{{ $trend->month }}</td>
                    <td>{{ $trend->leads }}</td>
                    <td>{{ $trend->closed }}</td>
                    <td><span class="badge bg-{{ $trend->rate >= 10 ? 'green' : ($trend->rate >= 5 ? 'yellow' : 'red') }}-lt">{{ $trend->rate }}%</span></td>
                    <td>
                        <div class="progress progress-sm" style="width:100px;" role="progressbar" aria-valuenow="{{ $trend->rate }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $trend->month . ': ' . $trend->rate . '%' }}">
                            <div class="progress-bar bg-primary" style="width: {{ min($trend->rate * 2, 100) }}%"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>