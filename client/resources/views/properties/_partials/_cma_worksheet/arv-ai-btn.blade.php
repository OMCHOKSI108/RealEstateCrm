<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><path d="M10 13l-1 2l1 2"/><path d="M14 13l1 2l-1 2"/></svg>
            {{ __('Comparable Market Analysis') }}
        </h3>
        <div class="card-actions">
            <span class="badge bg-blue-lt">{{ $compCount }} {{ trans_choice('comp|comps', $compCount) }}</span>
            @if(auth()->user()->tenant->ai_enabled)
            <button type="button" class="btn btn-outline-purple btn-sm" id="arv-ai-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                {{ __('AI Market Analysis') }}
            </button>
            @endif
        </div>
    </div>
    <div class="card-body" id="arv-summary-section">
        @if($compCount > 0)
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="text-secondary small">{{ __('Avg Adjusted Price') }}</div>
                        <div class="fw-bold fs-3">{{ Fmt::currency($avgAdjusted, 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="text-secondary small">{{ __('Median Adjusted Price') }}</div>
                        <div class="fw-bold fs-3">{{ Fmt::currency($medianAdjusted, 0) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="text-secondary small">{{ __('Price Per Sqft') }}</div>
                        <div class="fw-bold fs-3">{{ $pricePerSqft > 0 ? Fmt::currency($pricePerSqft, 0) : '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-sm">
                    <div class="card-body">
                        <div class="text-secondary small">{{ __('Suggested List Price') }}</div>
                        <div class="fw-bold fs-4">{{ Fmt::currency($suggestedLow, 0) }} &ndash; {{ Fmt::currency($suggestedHigh, 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                @if($listPrice > 0)
                    <span class="text-secondary">{{ __('List Price:') }}</span>
                    <strong>{{ Fmt::currency($listPrice) }}</strong>
                    @if($pricePosition === 'competitive')
                        <span class="badge bg-green-lt ms-2">{{ __('Competitive Price') }}</span>
                    @elseif($pricePosition === 'premium')
                        <span class="badge bg-yellow-lt ms-2">{{ __('Premium Price') }}</span>
                    @elseif($pricePosition === 'below_market')
                        <span class="badge bg-blue-lt ms-2">{{ __('Below Market') }}</span>
                    @endif
                @endif
            </div>
            <div class="col-md-6">
                @if($pricePerSqft > 0)
                    <span class="text-secondary">{{ __('Avg Comp Sqft:') }}</span>
                    <strong>{{ number_format($avgSqft, 0) }}</strong>
                @endif
            </div>
        </div>

        {{-- CMA Chart --}}
        <div id="arv-chart" style="height:250px;" class="mb-3" role="img" aria-label="{{ __('Bar chart showing comparable sale adjusted prices with suggested list price range') }}"></div>
        @else
        <div class="text-center text-secondary py-3">
            <p>{{ __('No comparable sales added yet. Add comps below to calculate the CMA.') }}</p>
        </div>
        @endif
    </div>
</div>