<div class="mb-3 p-3 rounded" style="background: #f6f8fb;">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-secondary d-block">{{ __('Condition') }}</small>
                    <strong>{{ __(ucfirst($lead->property->condition ?? '-')) }}</strong>
                </div>
                <div class="col-md-2">
                    <small class="text-secondary d-block">{{ Fmt::areaUnit() }}</small>
                    <strong>{{ $lead->property->square_footage ? Fmt::area($lead->property->square_footage) : '-' }}</strong>
                </div>
                <div class="col-md-2">
                    <small class="text-secondary d-block">{{ __('Year Built') }}</small>
                    <strong>{{ $lead->property->year_built ?? '-' }}</strong>
                </div>
                @if(($businessMode ?? 'wholesale') === 'wholesale')
                <div class="col-md-2">
                    <small class="text-secondary d-block">{{ __('MAO') }}</small>
                    <strong class="{{ ($lead->property->mao ?? 0) >= 0 ? 'text-green' : 'text-red' }}">
                        {{ Fmt::currency($lead->property->mao ?? 0, 0) }}
                    </strong>
                </div>
                <div class="col-md-3">
                    <small class="text-secondary d-block">{{ __('Distress Markers') }}</small>
                    @if(!empty($lead->property->distress_markers) && is_array($lead->property->distress_markers))
                        @foreach($lead->property->distress_markers as $marker)
                            <span class="badge bg-orange-lt me-1">{{ __(ucwords(str_replace('_', ' ', $marker))) }}</span>
                        @endforeach
                    @else
                        <span class="text-secondary">{{ __('None') }}</span>
                    @endif
                </div>
                @else
                <div class="col-md-2">
                    <small class="text-secondary d-block">{{ __('List Price') }}</small>
                    <strong>{{ $lead->property->list_price ? Fmt::currency($lead->property->list_price, 0) : '-' }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-secondary d-block">{{ __('Listing Status') }}</small>
                    @php $ls = $lead->property->listing_status; @endphp
                    @if($ls)
                        <span class="badge bg-{{ $ls === 'active' ? 'green' : ($ls === 'pending' ? 'yellow' : ($ls === 'sold' ? 'blue' : 'secondary')) }}-lt">{{ __(ucfirst($ls)) }}</span>
                    @else
                        <span class="text-secondary">-</span>
                    @endif
                </div>
                @endif
            </div>
            @if(auth()->user()->tenant->ai_enabled)
            <div class="mt-2 d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-outline-purple btn-sm ai-prop-btn" data-action="offer-strategy" data-prop-id="{{ $lead->property->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Offer Strategy') }}
                </button>
                <button type="button" class="btn btn-outline-purple btn-sm ai-prop-btn" data-action="property-description" data-prop-id="{{ $lead->property->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Property Description') }}
                </button>
                <button type="button" class="btn btn-outline-purple btn-sm ai-prop-btn" data-action="comparable-sales" data-prop-id="{{ $lead->property->id }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                    {{ __('AI Comparable Sales') }}
                </button>
            </div>
            @endif
        </div>