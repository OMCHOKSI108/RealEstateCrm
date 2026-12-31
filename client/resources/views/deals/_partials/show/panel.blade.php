<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
                    {{ __('Lead') }}
                </h3>
                <div class="card-actions">
                    <a href="{{ route('leads.show', $deal->lead) }}" class="btn btn-outline-primary btn-sm">
                        {{ __('Open Lead') }}
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm ms-1" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11 7h-5a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-5"/><line x1="10" y1="14" x2="20" y2="4"/><polyline points="15 4 20 4 20 9"/></svg>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <span class="avatar avatar-md bg-primary-lt me-3">{{ strtoupper(substr($deal->lead->first_name, 0, 1)) }}{{ strtoupper(substr($deal->lead->last_name, 0, 1)) }}</span>
                    <div>
                        <div class="fw-bold">{{ $deal->lead->full_name }}</div>
                        <div class="d-flex gap-2 mt-1">
                            @php $tempColors = ['hot' => 'bg-red-lt', 'warm' => 'bg-yellow-lt', 'cold' => 'bg-azure-lt']; @endphp
                            <span class="badge {{ $tempColors[$deal->lead->temperature] ?? 'bg-secondary-lt' }}">{{ __(ucfirst($deal->lead->temperature)) }}</span>
                            <span class="badge crm-pipeline-badge" data-pipeline-status="{{ $deal->lead->status }}">{{ __(ucwords(str_replace('_', ' ', $deal->lead->status))) }}</span>
                        </div>
                    </div>
                </div>
                <div class="datagrid" style="--tblr-datagrid-item-width: 100%;">
                    @if($deal->lead->phone)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Phone') }}</div>
                        <div class="datagrid-content">
                            <a href="tel:{{ $deal->lead->phone }}" class="text-reset">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>
                                {{ $deal->lead->phone }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($deal->lead->email)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Email') }}</div>
                        <div class="datagrid-content">
                            <a href="mailto:{{ $deal->lead->email }}" class="text-reset">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                                {{ $deal->lead->email }}
                            </a>
                        </div>
                    </div>
                    @endif
                    @if($deal->lead->property)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Property') }}</div>
                        <div class="datagrid-content">{{ $deal->lead->property->address }}@if($deal->lead->property->city), {{ $deal->lead->property->city }}@endif</div>
                    </div>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    @if($deal->lead->property->after_repair_value)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('ARV') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->lead->property->after_repair_value) }}</div>
                    </div>
                    @endif
                    @if($deal->lead->property->repair_estimate)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Repairs') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->lead->property->repair_estimate) }}</div>
                    </div>
                    @endif
                    @else
                    @if($deal->lead->property->list_price)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('List Price') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->lead->property->list_price) }}</div>
                    </div>
                    @endif
                    @if($deal->lead->property->listing_status)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Listing Status') }}</div>
                        <div class="datagrid-content">
                            @php $listingStatusColors = ['active' => 'bg-green-lt', 'pending' => 'bg-yellow-lt', 'sold' => 'bg-purple-lt', 'withdrawn' => 'bg-red-lt', 'expired' => 'bg-secondary-lt']; @endphp
                            <span class="badge {{ $listingStatusColors[$deal->lead->property->listing_status] ?? 'bg-blue-lt' }}">{{ __(ucfirst($deal->lead->property->listing_status)) }}</span>
                        </div>
                    </div>
                    @endif
                    @endif
                    @endif
                    @if(($businessMode ?? 'wholesale') === 'wholesale' && $deal->lead->motivation_score)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Motivation') }}</div>
                        <div class="datagrid-content">
                            @php $ms = $deal->lead->motivation_score; @endphp
                            <span class="badge {{ $ms >= 70 ? 'bg-green-lt' : ($ms >= 40 ? 'bg-yellow-lt' : 'bg-secondary-lt') }}">{{ $ms }}/100</span>
                            @if($deal->lead->ai_motivation_score !== null)
                            <span class="badge bg-purple-lt ms-1" title="{{ __('AI Score') }}">{{ $deal->lead->ai_motivation_score }}/100</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
                @if($deal->lead->do_not_contact)
                <div class="alert alert-danger mt-2 mb-0 py-1 px-2">
                    <small class="fw-bold">{{ __('Do Not Contact') }}</small>
                </div>
                @endif
            </div>
        </div>