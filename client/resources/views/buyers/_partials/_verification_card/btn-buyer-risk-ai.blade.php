<div class="col-md-6">
{{-- Buyer Score Card --}}
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/></svg>
            {{ __('Buyer Score') }}
        </h3>
        <div class="card-actions">
            @if(auth()->user()->tenant->ai_enabled)
            <button type="button" class="btn btn-outline-purple btn-sm" id="btn-buyer-risk-ai">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 6a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6z"/></svg>
                {{ __('AI Risk Assessment') }}
            </button>
            @endif
            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-recalculate-score">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
                {{ __('Recalculate') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                {{-- Circular Score Display --}}
                <div style="position:relative; width:100px; height:100px;">
                    <svg viewBox="0 0 36 36" style="width:100px; height:100px; transform:rotate(-90deg);">
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e9ecef" stroke-width="3"/>
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="{{ $scoreColor }}" stroke-width="3" stroke-dasharray="{{ $buyerScore }}, 100" stroke-linecap="round"/>
                    </svg>
                    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center;">
                        <span class="fw-bold fs-2" id="score-display">{{ $buyerScore }}</span>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="mb-2">
                    <span class="badge {{ $scoreBg }}">{{ $scoreLabel }}</span>
                </div>
                {{-- Score Breakdown --}}
                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">{{ __('POF Verified') }}</span>
                        <span>{{ $buyer->pof_verified ? '+20' : '0' }} / 20</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">{{ __('Purchase History') }}</span>
                        <span>
                            @php
                                $tp = $buyer->total_purchases ?? 0;
                                $phScore = $tp >= 6 ? 30 : ($tp >= 3 ? 20 : ($tp >= 1 ? 10 : 0));
                            @endphp
                            {{ $phScore }} / 30
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">{{ __('Close Speed') }}</span>
                        <span>
                            @php
                                $acd = $buyer->avg_close_days;
                                $csScore = 0;
                                if ($acd !== null && $tp > 0) {
                                    $csScore = $acd < 14 ? 20 : ($acd < 30 ? 15 : ($acd < 60 ? 10 : 5));
                                }
                            @endphp
                            {{ $csScore }} / 20
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-secondary">{{ __('Recency') }}</span>
                        <span>
                            @php
                                $recScore = 0;
                                if ($buyer->last_purchase_at) {
                                    $daysSince = now()->diffInDays($buyer->last_purchase_at);
                                    $recScore = $daysSince < 30 ? 15 : ($daysSince < 90 ? 10 : ($daysSince < 180 ? 5 : 0));
                                }
                            @endphp
                            {{ $recScore }} / 15
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">{{ __('Profile & Prefs') }}</span>
                        <span>
                            @php
                                $profScore = ($buyer->phone && $buyer->email && $buyer->company) ? 5 : 0;
                                $prefScore = (($buyer->preferred_property_types && count($buyer->preferred_property_types) > 0) && ($buyer->preferred_zip_codes && count($buyer->preferred_zip_codes) > 0)) ? 10 : 0;
                            @endphp
                            {{ $profScore + $prefScore }} / 15
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>