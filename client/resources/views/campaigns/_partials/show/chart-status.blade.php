<div class="col-lg-8">
        <div class="row mb-3">
            {{-- Lead Status Breakdown --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Lead Status Breakdown') }}</h3>
                    </div>
                    <div class="card-body">
                        @if(count($statusBreakdown) > 0)
                            <div id="chart-status" style="min-height: 260px;"></div>
                        @else
                            <div class="text-center py-4 text-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 3.2a9 9 0 1 0 10.8 10.8a1 1 0 0 0 -1 -1h-3.8a4.5 4.5 0 1 1 -5 -5v-3.8a1 1 0 0 0 -1 -1"/><path d="M15 3.5a9 9 0 0 1 5.5 5.5h-4.5v-4.5"/></svg>
                                <div>{{ __('No lead data yet') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            {{-- Temperature Distribution --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Lead Temperature Distribution') }}</h3>
                    </div>
                    <div class="card-body">
                        @if(count($temperatureBreakdown) > 0)
                            <div id="chart-temperature" style="min-height: 260px;"></div>
                        @else
                            <div class="text-center py-4 text-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 3.2a9 9 0 1 0 10.8 10.8a1 1 0 0 0 -1 -1h-3.8a4.5 4.5 0 1 1 -5 -5v-3.8a1 1 0 0 0 -1 -1"/><path d="M15 3.5a9 9 0 0 1 5.5 5.5h-4.5v-4.5"/></svg>
                                <div>{{ __('No lead data yet') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Budget vs Spend Progress --}}
        @if($campaign->budget > 0)
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Budget Utilization') }}</h3>
            </div>
            <div class="card-body">
                @php
                    $budgetPct = min(round(($spend / (float)$campaign->budget) * 100), 100);
                    $budgetColor = $budgetPct >= 90 ? 'bg-red' : ($budgetPct >= 70 ? 'bg-yellow' : 'bg-green');
                @endphp
                <div class="d-flex justify-content-between mb-1">
                    <span>{{ \Fmt::currency($spend) }} {{ __('of') }} {{ \Fmt::currency($campaign->budget) }}</span>
                    <span class="fw-bold">{{ $budgetPct }}%</span>
                </div>
                <div class="progress progress-lg">
                    <div class="progress-bar {{ $budgetColor }}" style="width: {{ $budgetPct }}%" role="progressbar" aria-valuenow="{{ $budgetPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                @if($budgetPct >= 90)
                    <small class="text-danger mt-1 d-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01"/><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/></svg>
                        {{ __('Budget nearly exhausted') }}
                    </small>
                @endif
            </div>
        </div>
        @endif

        {{-- Leads Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('Campaign Leads') }} ({{ number_format($leadCount) }})</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Temperature') }}</th>
                            <th>{{ __('Agent') }}</th>
                            <th>{{ __('Added') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads as $lead)
                        <tr>
                            <td>
                                <a href="{{ route('leads.show', $lead) }}">{{ $lead->full_name }}</a>
                            </td>
                            <td class="text-secondary">
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}" class="text-reset text-decoration-none">{{ $lead->phone }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-green-lt">{{ __(ucwords(str_replace('_', ' ', $lead->status))) }}</span>
                            </td>
                            <td>
                                @php
                                    $tempColors = ['hot' => 'bg-red-lt', 'warm' => 'bg-yellow-lt', 'cold' => 'bg-azure-lt'];
                                @endphp
                                <span class="badge {{ $tempColors[$lead->temperature] ?? 'bg-secondary-lt' }}">{{ __(ucfirst($lead->temperature)) }}</span>
                            </td>
                            <td class="text-secondary">{{ $lead->agent->name ?? '-' }}</td>
                            <td class="text-secondary">{{ $lead->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-secondary">{{ __('No leads assigned to this campaign yet.') }}</div>
                                <small class="text-secondary">{{ __('Set campaign_id on leads to link them to this campaign.') }}</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($leads->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-secondary">{{ __('Showing') }} <span>{{ $leads->firstItem() ?? 0 }}</span> {{ __('to') }} <span>{{ $leads->lastItem() ?? 0 }}</span> {{ __('of') }} <span>{{ $leads->total() }}</span> {{ __('entries') }}</p>
                <div class="ms-auto">
                    {{ $leads->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>