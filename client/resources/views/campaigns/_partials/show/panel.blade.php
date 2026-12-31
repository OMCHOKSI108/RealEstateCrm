<div class="col-lg-4">
        {{-- Campaign Details --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Campaign Details') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Type') }}</div>
                        <div class="datagrid-content">
                            <span class="badge {{ $typeColors[$campaign->type] ?? 'bg-secondary-lt' }}">
                                {{ \App\Models\Campaign::typeLabel($campaign->type) }}
                            </span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Status') }}</div>
                        <div class="datagrid-content">
                            <span class="badge {{ $statusColors[$campaign->status] ?? 'bg-secondary' }}">
                                {{ \App\Models\Campaign::statusLabel($campaign->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Budget') }}</div>
                        <div class="datagrid-content">{{ $campaign->budget ? \Fmt::currency($campaign->budget) : __('Not set') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Actual Spend') }}</div>
                        <div class="datagrid-content">{{ $spend > 0 ? \Fmt::currency($spend) : __('None') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Target Count') }}</div>
                        <div class="datagrid-content">{{ $campaign->target_count > 0 ? number_format($campaign->target_count) : __('Not set') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Start Date') }}</div>
                        <div class="datagrid-content">{{ $campaign->start_date ? $campaign->start_date->format('M d, Y') : __('Not set') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('End Date') }}</div>
                        <div class="datagrid-content">{{ $campaign->end_date ? $campaign->end_date->format('M d, Y') : __('Not set') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Created By') }}</div>
                        <div class="datagrid-content">{{ $campaign->createdBy->name ?? __('Unknown') }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Created') }}</div>
                        <div class="datagrid-content">{{ $campaign->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Performance Summary --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Performance Summary') }}</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-vcenter card-table">
                    <tbody>
                        <tr>
                            <td class="text-secondary">{{ __('Total Leads') }}</td>
                            <td class="text-end fw-bold">{{ number_format($leadCount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Created') }}</td>
                            <td class="text-end fw-bold">{{ number_format($dealCount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('Lead-to-Deal Rate') }}</td>
                            <td class="text-end fw-bold">{{ $leadCount > 0 ? round(($dealCount / $leadCount) * 100, 1) . '%' : __('N/A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('Close Rate') }}</td>
                            <td class="text-end fw-bold">{{ $dealCount > 0 ? round(($closedDealCount / $dealCount) * 100, 1) . '%' : __('N/A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('Revenue') }}</td>
                            <td class="text-end fw-bold text-green">{{ \Fmt::currency($revenue) }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('Cost Per Lead') }}</td>
                            <td class="text-end fw-bold">{{ $costPerLead !== null ? \Fmt::currency($costPerLead) : __('N/A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('Cost Per Deal') }}</td>
                            <td class="text-end fw-bold">{{ ($dealCount > 0 && $spend > 0) ? \Fmt::currency(round($spend / $dealCount, 2)) : __('N/A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary">{{ __('ROI') }}</td>
                            <td class="text-end fw-bold {{ ($roi !== null && $roi >= 0) ? 'text-green' : (($roi !== null) ? 'text-red' : '') }}">
                                {{ $roi !== null ? $roi . '%' : __('N/A') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Notes --}}
        @if($campaign->notes)
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('Notes') }}</h3>
            </div>
            <div class="card-body">
                <p class="text-secondary mb-0" style="white-space: pre-wrap;">{{ $campaign->notes }}</p>
            </div>
        </div>
        @endif
    </div>