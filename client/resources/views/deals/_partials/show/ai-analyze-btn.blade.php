<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transaction Information') : __('Deal Information') }}</h3>
                <div class="card-actions">
                    @if(auth()->user()->tenant->ai_enabled)
                    <button type="button" class="btn btn-outline-purple btn-sm" id="ai-analyze-btn" title="{{ __('AI Deal Analysis') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-brain" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15.5 13a3.5 3.5 0 0 0 -3.5 3.5v1a3.5 3.5 0 0 0 7 0v-1.8"/><path d="M8.5 13a3.5 3.5 0 0 1 3.5 3.5v1a3.5 3.5 0 0 1 -7 0v-1.8"/><path d="M17.5 16a3.5 3.5 0 0 0 0 -7h-.5"/><path d="M19 9.3v-2.8a3.5 3.5 0 0 0 -7 0"/><path d="M6.5 16a3.5 3.5 0 0 1 0 -7h.5"/><path d="M5 9.3v-2.8a3.5 3.5 0 0 1 7 0v10"/></svg>
                        {{ __('AI Analysis') }}
                    </button>
                    <button type="button" class="btn btn-outline-info btn-sm" id="ai-stage-advice-btn" title="{{ __('AI Stage Advice') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bulb" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h1m8 -9v1m8 8h1m-15.4 -6.4l.7 .7m12.1 -.7l-.7 .7"/><path d="M9 16a5 5 0 1 1 6 0a3.5 3.5 0 0 0 -1 3a2 2 0 0 1 -4 0a3.5 3.5 0 0 0 -1 -3"/><path d="M9.7 17l4.6 0"/></svg>
                        {{ __('Stage Advice') }}
                    </button>
                    @endif
                    @if(($businessMode ?? 'wholesale') === 'realestate' && auth()->user()->tenant->ai_enabled)
                    <button type="button" class="btn btn-outline-purple btn-sm" id="marketing-kit-btn" title="{{ __('Marketing Kit') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8"/></svg>
                        {{ __('Marketing Kit') }}
                    </button>
                    @endif
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <a href="{{ route('disposition.show', $deal) }}" class="btn btn-outline-cyan btn-sm" title="{{ __('Disposition Room') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                        {{ __('Disposition Room') }}
                    </a>
                    @endif
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <a href="{{ route('documents.investorPacket', $deal) }}" class="btn btn-outline-orange btn-sm" target="_blank" title="{{ __('Investor Packet') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
                        {{ __('Investor Packet') }}
                    </a>
                    @endif
                    <a href="{{ route('pipeline') }}" class="btn btn-outline-secondary btn-sm">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Back to Transactions') : __('Back to Pipeline') }}</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Stage') }}</div>
                        <div class="datagrid-content">
                            <span class="badge crm-pipeline-badge" data-pipeline-status="{{ $deal->stage }}">{{ \App\Models\Deal::stageLabel($deal->stage) }}</span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Agent') }}</div>
                        <div class="datagrid-content">{{ $deal->agent->name ?? '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Matched') }} {{ $modeTerms['buyer_label'] ?? __('Buyers') }}</div>
                        <div class="datagrid-content">
                            @if($deal->buyerMatches->count())
                                <span class="badge bg-green-lt">{{ $deal->buyerMatches->count() }}</span>
                                <span class="text-secondary small ms-1">{{ __('best') }}: {{ $deal->buyerMatches->max('match_score') }}%</span>
                            @else
                                <span class="text-secondary">{{ __('None') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Contract Price') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->contract_price) }}</div>
                    </div>
                    @if($businessMode === 'wholesale')
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Assignment Fee') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->assignment_fee) }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Earnest Money') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->earnest_money) }}</div>
                    </div>
                    @else
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Listing Commission') }}</div>
                        <div class="datagrid-content">{{ $deal->listing_commission_pct ? $deal->listing_commission_pct . '%' : '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Buyer Commission') }}</div>
                        <div class="datagrid-content">{{ $deal->buyer_commission_pct ? $deal->buyer_commission_pct . '%' : '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Total Commission') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($deal->total_commission) }}</div>
                    </div>
                    @if($deal->mls_number)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('MLS #') }}</div>
                        <div class="datagrid-content">{{ $deal->mls_number }}</div>
                    </div>
                    @endif
                    @endif
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Contract Date') }}</div>
                        <div class="datagrid-content">{{ $deal->contract_date ? Fmt::date($deal->contract_date) : '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Closing Date') }}</div>
                        <div class="datagrid-content">{{ $deal->closing_date ? $deal->closing_date->format('M d, Y') : '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Inspection Period') }}</div>
                        <div class="datagrid-content">{{ $deal->inspection_period_days ? $deal->inspection_period_days . ' ' . __('days') : '-' }}</div>
                    </div>
                </div>

                @if($deal->stage === 'under_contract' && $deal->due_diligence_end_date)
                <div class="mt-3">
                    <div class="alert {{ $deal->is_due_diligence_urgent ? 'alert-danger' : 'alert-info' }}">
                        <strong>{{ __('Due Diligence:') }}</strong>
                        {{ __('Ends') }} {{ $deal->due_diligence_end_date->format('M d, Y') }}
                        @if($deal->due_diligence_days_remaining !== null)
                            ({{ $deal->due_diligence_days_remaining }} {{ __('days remaining') }})
                        @endif
                    </div>
                </div>
                @endif

                @if($deal->notes)
                <div class="mt-3">
                    <h4>{{ __('Notes') }}</h4>
                    <p>{{ $deal->notes }}</p>
                </div>
                @endif
            </div>
        </div>