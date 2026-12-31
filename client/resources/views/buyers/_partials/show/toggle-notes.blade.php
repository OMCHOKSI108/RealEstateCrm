<div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Client Details') : __('Buyer Details') }}</h3>
                <div class="card-actions">
                    <a href="{{ route('buyers.edit', $buyer) }}" class="btn btn-outline-primary btn-sm">{{ __('Edit') }}</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Full Name') }}</div>
                        <div class="datagrid-content">{{ $buyer->full_name }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Company') }}</div>
                        <div class="datagrid-content">{{ $buyer->company ?? '-' }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Phone') }}</div>
                        <div class="datagrid-content">@if($buyer->phone)<a href="tel:{{ $buyer->phone }}" class="text-reset"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg> {{ $buyer->phone }}</a>@else - @endif</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Email') }}</div>
                        <div class="datagrid-content">@if($buyer->email)<a href="mailto:{{ $buyer->email }}" class="text-reset"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg> {{ $buyer->email }}</a>@else - @endif</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Budget') : __('Max Purchase Price') }}</div>
                        <div class="datagrid-content">{{ Fmt::currency($buyer->max_purchase_price) }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Total') }} {{ $modeTerms['deal_label'] ?? __('Deals') }}s {{ __('Closed') }}</div>
                        <div class="datagrid-content">{{ $buyer->total_deals_closed ?? 0 }}</div>
                    </div>
                </div>
                @if($buyer->notes)
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="datagrid-title">{{ __('Notes') }}</div>
                            <a href="#" class="small text-muted" id="toggle-notes" style="display:none;" onclick="event.preventDefault(); var el=document.getElementById('buyer-notes-box'); var open=el.style.maxHeight!=='4.5rem'; el.style.maxHeight=open?'4.5rem':'none'; el.style.overflow=open?'hidden':'visible'; this.textContent=open?'{{ __('Show more') }}':'{{ __('Show less') }}';">{{ __('Show more') }}</a>
                        </div>
                        <div id="buyer-notes-box" class="text-secondary" style="white-space: pre-wrap; max-height: 4.5rem; overflow: hidden;">{{ $buyer->notes }}</div>
                    </div>
                    <script>document.addEventListener('DOMContentLoaded', function(){ var el=document.getElementById('buyer-notes-box'); if(el.scrollHeight > el.clientHeight){ document.getElementById('toggle-notes').style.display=''; } });</script>
                @endif
            </div>
        </div>
    </div>